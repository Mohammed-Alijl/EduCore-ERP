<?php

namespace Database\Seeders;

use App\Models\Cms\CmsPage;
use App\Models\Cms\CmsSection;
use App\Services\CMS\CmsService;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Landing Page ───
        $landingPage = CmsPage::firstOrCreate(
            ['slug' => 'landing'],
            [
                'title' => ['en' => 'Landing Page', 'ar' => 'الصفحة الرئيسية'],
                'type' => 'landing',
                'is_published' => true,
            ]
        );

        $legacyOrder = ['hero', 'features', 'about', 'stats', 'programs', 'testimonials', 'faq', 'newsletter', 'contact', 'footer'];
        $existing = $landingPage->sections()->get();
        $upgradeOrder = $existing->pluck('section_key')->all() === $legacyOrder
            && $existing->pluck('sort_order')->all() === range(1, 10);
        $lastOrder = (int) $existing->max('sort_order');
        $copyKeys = [
            'hero' => ['hero.headline', 'hero.description'],
            'features' => ['features.title', 'features.intro'],
            'operations' => ['operations.title', null],
            'programs' => ['programs.title', 'programs.intro'],
            'about' => ['about.control.title', 'about.control.intro'],
            'faq' => ['faq.lead', 'faq.intro'],
            'contact' => ['contact.demo.title', 'contact.demo.intro'],
            'footer' => [null, 'footer.madar.description'],
        ];
        $legacyTitles = [
            'hero' => ['en' => 'Hero Section', 'ar' => 'القسم الرئيسي'],
            'features' => ['en' => 'Features', 'ar' => 'المميزات'],
            'programs' => ['en' => 'Programs', 'ar' => 'البرامج'],
            'about' => ['en' => 'About Us', 'ar' => 'من نحن'],
            'faq' => ['en' => 'FAQ', 'ar' => 'الأسئلة الشائعة'],
            'contact' => ['en' => 'Contact', 'ar' => 'اتصل بنا'],
            'footer' => ['en' => 'Footer', 'ar' => 'التذييل'],
        ];

        foreach (CmsService::LANDING_SECTIONS as $index => $key) {
            $defaults = ['title' => [], 'subtitle' => [], 'content' => []];
            foreach (['en', 'ar'] as $locale) {
                $defaults['title'][$locale] = $copyKeys[$key][0] ? __('site.'.$copyKeys[$key][0], [], $locale) : '';
                $defaults['subtitle'][$locale] = $copyKeys[$key][1] ? __('site.'.$copyKeys[$key][1], [], $locale) : '';
                if ($key === 'faq') {
                    foreach (__('site.faq.items', [], $locale) as $itemIndex => $item) {
                        $defaults['content']['items'][$itemIndex]['question_'.$locale] = $item['question'];
                        $defaults['content']['items'][$itemIndex]['answer_'.$locale] = $item['answer'];
                    }
                }
                if ($key === 'features') {
                    foreach (['layers', 'calendar-days', 'clipboard-check'] as $itemIndex => $icon) {
                        $number = $itemIndex + 1;
                        $defaults['content']['items'][$itemIndex]['title_'.$locale] = __("site.features.step_{$number}_title", [], $locale);
                        $defaults['content']['items'][$itemIndex]['desc_'.$locale] = __("site.features.step_{$number}_desc", [], $locale);
                        $defaults['content']['items'][$itemIndex]['chain_'.$locale] = __("site.features.step_{$number}_chain", [], $locale);
                        $defaults['content']['items'][$itemIndex]['icon'] = $icon;
                    }
                }
            }
            $defaults['sort_order'] = $existing->isEmpty() || $upgradeOrder ? $index + 1 : ++$lastOrder;
            $section = CmsSection::firstOrCreate(['cms_page_id' => $landingPage->id, 'section_key' => $key], $defaults);

            // Replace only known seed labels, never an editor's custom copy or order.
            foreach ($legacyTitles[$key] ?? [] as $locale => $oldTitle) {
                if ($section->getTranslation('title', $locale, false) === $oldTitle) {
                    $section->setTranslation('title', $locale, $defaults['title'][$locale]);
                }
            }
            if ($upgradeOrder) {
                $section->sort_order = $index + 1;
            }
            if ($section->isDirty()) {
                $section->save();
            }
        }

        // ─── Legal Pages ───
        $legalPages = [
            [
                'slug' => 'privacy-policy',
                'title' => ['en' => 'Privacy Policy', 'ar' => 'سياسة الخصوصية'],
                'content' => ['en' => null, 'ar' => null],
                'meta_description' => ['en' => 'Our privacy policy', 'ar' => 'سياسة الخصوصية الخاصة بنا'],
            ],
            [
                'slug' => 'terms-of-service',
                'title' => ['en' => 'Terms of Service', 'ar' => 'شروط الخدمة'],
                'content' => ['en' => null, 'ar' => null],
                'meta_description' => ['en' => 'Our terms of service', 'ar' => 'شروط الخدمة الخاصة بنا'],
            ],
            [
                'slug' => 'cookie-policy',
                'title' => ['en' => 'Cookie Policy', 'ar' => 'سياسة ملفات تعريف الارتباط'],
                'content' => ['en' => null, 'ar' => null],
                'meta_description' => ['en' => 'Our cookie policy', 'ar' => 'سياسة ملفات تعريف الارتباط الخاصة بنا'],
            ],
        ];

        foreach ($legalPages as $page) {
            CmsPage::firstOrCreate(
                ['slug' => $page['slug']],
                array_merge($page, ['type' => 'legal', 'is_published' => true])
            );
        }
    }
}
