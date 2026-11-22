// Run against the isolated seeded QA server on port 8765, never production.
import puppeteer from 'puppeteer';
import assert from 'node:assert/strict';
import {writeFile} from 'node:fs/promises';

const browser = await puppeteer.launch({headless: true, executablePath: '/usr/bin/google-chrome', args: ['--no-sandbox']});
const report = [];
try {
    for (const locale of ['en', 'ar']) {
        for (const [width, height] of [[1440, 1000], [1024, 1000], [768, 1000], [390, 1000], [320, 1000], [390, 320], [768, 360], [320, 480]]) {
            const page = await browser.newPage();
            const failures = [];
            page.on('pageerror', error => failures.push(error.message));
            const check = (label, value) => { if (!value) failures.push(label); };
            await page.setViewport({width, height});
            const response = await page.goto(`http://127.0.0.1:8765/${locale}`, {waitUntil: 'networkidle0'});
            check('page returns 200', response.status() === 200);
            await page.waitForFunction(() => window.Alpine && document.querySelector('nav')._x_dataStack);
            await page.evaluate(() => document.fonts.ready);
            const geometry = await page.evaluate(() => ({
                overflow: document.documentElement.scrollWidth > innerWidth,
                clearance: document.querySelector('#hero').getBoundingClientRect().top >= document.querySelector('nav').getBoundingClientRect().bottom,
                links: [...document.querySelectorAll('a[href^="#"]')].every(el => document.getElementById(el.hash.slice(1))),
                roleLinks: document.querySelectorAll('#programs article a').length,
                gutter: document.querySelector('#hero h1').getBoundingClientRect().left,
                navHeight: document.querySelector('nav').getBoundingClientRect().height,
            }));
            check('no horizontal overflow', !geometry.overflow);
            check('fixed-navigation clearance', geometry.clearance);
            check('section links have targets', geometry.links);
            check('four role links', geometry.roleLinks === 4);
            if (width === 1440) {
                check('137px desktop navigation', geometry.navHeight === 137);
                if (locale === 'en') check('80px desktop gutter', geometry.gutter === 80);
            }
            await page.evaluate(() => document.querySelectorAll('[x-data^="scrollReveal"]').forEach(el => { Alpine.$data(el).shown = true; }));
            await page.waitForFunction(() => [...document.querySelectorAll('[x-data^="scrollReveal"]')].every(el => getComputedStyle(el).opacity === '1'));
            check('section text not clipped', await page.evaluate(() => [...document.querySelectorAll('section p,section h1,section h2,section h3,section a')].every(el => {
                const rect = el.getBoundingClientRect();
                return !rect.width || (rect.left >= -1 && rect.right <= innerWidth + 1);
            })));
            if (height === 1000 && [1440, 390].includes(width)) {
                await page.screenshot({path: `/tmp/opencode/madar-${locale}-${width}.png`, fullPage: true});
            }
            if (width < 1024) {
                const button = 'nav button';
                const menu = 'nav > div[x-show="mobileMenuOpen"]';
                check('localized menu label', await page.$eval(button, (el, locale) => el.getAttribute('aria-label') === (locale === 'ar' ? 'تبديل القائمة' : 'Toggle menu'), locale));
                check('collapsed state announced', await page.$eval(button, el => el.getAttribute('aria-expanded') === 'false'));
                await page.click(button);
                await page.waitForFunction(selector => getComputedStyle(document.querySelector(selector)).opacity === '1', {}, menu);
                check('expanded state announced', await page.$eval(button, el => el.getAttribute('aria-expanded') === 'true' && document.getElementById(el.getAttribute('aria-controls'))));
                check('menu fits short viewport', await page.$eval(menu, el => el.getBoundingClientRect().bottom <= innerHeight));
                await page.focus(button);
                const linkCount = await page.$$eval(`${menu} a`, els => els.length);
                for (let index = 0; index < linkCount; index++) {
                    await page.keyboard.press('Tab');
                    check('menu keyboard target reachable', await page.evaluate(selector => {
                        const el = document.activeElement;
                        const rect = el.getBoundingClientRect();
                        return el.closest(selector) && rect.top >= 80 && rect.bottom <= innerHeight;
                    }, menu));
                }
                await page.evaluate(() => window.scrollTo({top: 240, behavior: 'instant'}));
                await page.waitForFunction(() => window.scrollY === 240);
                check('open menu prevents navbar hiding', await page.$eval('nav', el => !Alpine.$data(el).hidden));
                await page.keyboard.press('Escape');
                check('Escape closes menu and restores trigger', await page.$eval(button, el => el.getAttribute('aria-expanded') === 'false' && document.activeElement === el));
                await page.waitForFunction(selector => getComputedStyle(document.querySelector(selector)).display === 'none', {}, menu);
                await page.click(button);
                await page.waitForFunction(selector => Alpine.$data(document.querySelector('nav')).mobileMenuOpen && getComputedStyle(document.querySelector(selector)).opacity === '1', {}, menu);
                await page.$eval(`${menu} > div > a:last-child`, el => el.scrollIntoView());
                await page.click(`${menu} > div > a:last-child`);
                await page.waitForFunction(() => location.hash === '#contact');
                check('last menu action closes menu', await page.$eval('nav', el => !Alpine.$data(el).mobileMenuOpen));
            } else {
                const strip = 'nav > div:nth-of-type(2)';
                await page.evaluate(() => { document.activeElement.blur(); window.scrollTo({top: 300, behavior: 'instant'}); });
                await page.waitForFunction(() => Alpine.$data(document.querySelector('nav')).scrolled);
                check('collapsed portals inert', await page.$eval(strip, el => el.inert));
                await page.evaluate(() => window.scrollTo({top: 250, behavior: 'instant'}));
                await page.waitForFunction(() => Math.abs(document.querySelector('nav').getBoundingClientRect().top) < 1);
                await page.focus('nav a');
                await page.evaluate(() => window.scrollTo({top: 350, behavior: 'instant'}));
                await page.waitForFunction(() => window.scrollY === 350);
                check('keyboard focus prevents navbar hiding', await page.$eval('nav', el => !Alpine.$data(el).hidden));
                for (let index = 0; index < 8; index++) {
                    await page.keyboard.press('Tab');
                    check('Tab never enters hidden portal strip', await page.evaluate(selector => !document.activeElement.closest(selector), strip));
                }
            }
            report.push({locale, width, height, failures});
            await page.close();
        }
    }
    await writeFile('/tmp/opencode/madar-browser-report.json', JSON.stringify(report, null, 2));
    console.log(JSON.stringify(report, null, 2));
    assert.equal(report.flatMap(row => row.failures).length, 0, 'Landing browser regressions');
} finally {
    await browser.close();
}
