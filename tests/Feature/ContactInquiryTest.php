<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\ViewErrorBag;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;

uses(RefreshDatabase::class);

it('stores a public inquiry without exposing its data', function (string $type) {
    $payload = [
        'inquiry_type' => $type,
        'name' => 'Sara Ali',
        'email' => 'sara@school.example',
        'school_name' => 'Madar School',
        'role' => 'administrator',
        'message' => 'Show us attendance and fees.',
        'id' => 999,
    ];

    $this->postJson('/contact-inquiries', $payload)
        ->assertCreated()
        ->assertJsonStructure(['message'])
        ->assertJsonMissing(['email' => $payload['email']]);

    unset($payload['id']);
    $this->assertDatabaseHas('contact_inquiries', $payload);
    $this->assertDatabaseCount('contact_inquiries', 1);
})->with(['demo', 'general']);

it('rejects invalid inquiry input without saving it', function (array $invalid, string $field) {
    $payload = array_merge([
        'inquiry_type' => 'demo', 'name' => 'Sara', 'email' => 'sara@school.example',
        'school_name' => 'Madar', 'role' => 'teacher',
    ], $invalid);

    $this->postJson('/contact-inquiries', $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors($field);

    $this->assertDatabaseCount('contact_inquiries', 0);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'invalid email' => [['email' => 'not-an-email'], 'email'],
    'missing school' => [['school_name' => ''], 'school_name'],
    'unknown role' => [['role' => 'root'], 'role'],
    'unknown type' => [['inquiry_type' => 'signup'], 'inquiry_type'],
    'long name' => [['name' => str_repeat('a', 256)], 'name'],
    'long message' => [['message' => str_repeat('a', 5001)], 'message'],
]);

it('accepts an optional message and redirects browser submissions to contact', function () {
    $this->post('/contact-inquiries', [
        'inquiry_type' => 'general', 'name' => 'Sara', 'email' => 'sara@school.example',
        'school_name' => 'Madar', 'role' => 'other',
    ])->assertRedirect(route('landing-page').'#contact')->assertSessionHas('inquiry_sent');

    $this->assertDatabaseHas('contact_inquiries', ['message' => null, 'inquiry_type' => 'general']);
});

it('limits public inquiry submissions', function () {
    $payload = [
        'inquiry_type' => 'demo', 'name' => 'Sara', 'email' => 'sara@school.example',
        'school_name' => 'Madar', 'role' => 'principal',
    ];

    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/contact-inquiries', $payload)->assertCreated();
    }

    $this->postJson('/contact-inquiries', $payload)->assertStatus(429);
    $this->assertDatabaseCount('contact_inquiries', 5);
});

it('renders localized contact fields and escapes CMS overrides', function (string $locale) {
    app()->setLocale($locale);
    $html = view('components.landing.contact', [
        'errors' => new ViewErrorBag,
        'cms' => (object) ['title' => '<script>alert(1)</script>', 'subtitle' => 'Custom introduction'],
    ])->render();

    expect($html)->toContain('action="'.route('contact-inquiries.store').'"')
        ->toContain('name="_token"')
        ->toContain('name="inquiry_type"')
        ->toContain('name="school_name"')
        ->toContain(__('site.contact.demo.school_name'))
        ->toContain('&lt;script&gt;alert(1)&lt;/script&gt;')
        ->not->toContain('<script>alert(1)</script>');
})->with(['en', 'ar']);

it('renders validation feedback after a browser posts an array into a text field', function (string $field) {
    $this->withoutMiddleware([LocaleSessionRedirect::class, LaravelLocalizationRedirectFilter::class]);
    $payload = [
        'inquiry_type' => 'demo', 'name' => 'Sara', 'email' => 'sara@school.example',
        'school_name' => 'Madar', 'role' => 'principal', 'message' => 'Show us the platform',
    ];
    $payload[$field] = ['bad'];
    $this->from(route('landing-page'))->post(route('contact-inquiries.store'), $payload)
        ->assertRedirect()->assertSessionHasErrors($field);
    $this->get(route('landing-page'))->assertOk()->assertSee('role="alert"', false);
    $this->assertDatabaseCount('contact_inquiries', 0);
})->with(['name', 'email', 'school_name', 'message']);
