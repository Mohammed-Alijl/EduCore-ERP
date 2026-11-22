<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;

uses(RefreshDatabase::class);

test('the landing route returns the redesigned page after locale selection', function () {
    $this->withoutMiddleware([LocaleSessionRedirect::class, LaravelLocalizationRedirectFilter::class])
        ->get(route('landing-page'))
        ->assertOk()
        ->assertViewIs('site.welcome')
        ->assertSee('id="operations"', false)
        ->assertSee('id="contact"', false);
});
