<?php

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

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
