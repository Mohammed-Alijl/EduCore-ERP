<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('sends bare visitors to their locale', function () {
    $this->get('/')->assertRedirect();
});

it('renders the redesigned navigation for guests', function () {
    $html = view('components.landing.nav')->render();

    expect($html)
        ->toContain(__('site.nav.portal'))
        ->toContain(__('site.nav.platform'))
        ->toContain(__('site.nav.faqs'))
        ->toContain(__('site.nav.request_demo'))
        ->toContain(__('site.nav.contact'))
        ->toContain(route('admin.login'))
        ->toContain(route('login'))
        ->toContain(route('guardian.login'));
});

it('renders the redesigned hero', function () {
    $html = view('components.landing.hero')->render();

    expect($html)
        ->toContain(__('site.hero.label'))
        ->toContain(__('site.hero.chip_1'))
        ->toContain(__('site.hero.scope_1'));
});

it('renders the connected school day section', function () {
    $html = view('components.landing.features')->render();

    expect($html)
        ->toContain(__('site.features.label'))
        ->toContain(__('site.features.step_1_title'));
});
