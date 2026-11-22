<?php

use App\Http\Controllers\Site\LandingController;
use App\Models\Cms\CmsPage;
use App\Models\Users\Admin;
use App\Services\CMS\CmsService;
use Database\Seeders\CmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\ViewErrorBag;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('renders all eight redesigned sections without a CMS page', function (string $locale) {
    app()->setLocale($locale);
    view()->share('errors', new ViewErrorBag);
    $view = app(LandingController::class)->index();
    $html = $view->render();

    expect($html)->toContain('dir="'.($locale === 'ar' ? 'rtl' : 'ltr').'"');
    $position = -1;
    foreach (['hero', 'features', 'operations', 'programs', 'about', 'faq', 'contact', 'footer'] as $key) {
        $next = strpos($html, 'id="'.$key.'"');
        expect($next)->not->toBeFalse()->toBeGreaterThan($position);
        $position = $next;
    }
    expect($html)->not->toContain('id="stats"', 'id="testimonials"', 'id="newsletter"');
    expect($view->getData())->not->toHaveKeys(['stats', 'grades']);
})->with(['en', 'ar']);

it('lets an authorized CMS editor save workflow content using the CMS endpoint', function () {
    $this->seed(CmsSeeder::class);
    $admin = Admin::forceCreate(['name' => 'CMS editor', 'email' => 'editor@school.example', 'password' => 'password', 'email_verified_at' => now(), 'status' => 1, 'roles_name' => ['CMS editor']]);
    $role = Role::create(['name' => 'CMS editor', 'guard_name' => 'admin']);
    foreach (['view_cms', 'edit_cms'] as $name) {
        $role->givePermissionTo(Permission::create(['name' => $name, 'guard_name' => 'admin']));
    }
    $admin->assignRole($role);
    $this->actingAs($admin, 'admin');
    $section = app(CmsService::class)->getSection('features');

    expect(view('admin.CMS.sections.edit', ['section' => $section])->render())
        ->toContain('action="'.route('admin.CMS.cms.sections.update', $section).'"');
    $this->putJson(route('admin.CMS.cms.sections.update', $section), [
        'title' => ['en' => 'Our connected day', 'ar' => 'يومنا المتصل'], 'is_visible' => false,
        'content' => ['items' => [['title_en' => 'Custom workflow', 'title_ar' => 'مسار مخصص', 'desc_en' => 'Our description', 'desc_ar' => 'وصفنا', 'icon' => 'layers']]],
    ])->assertOk()->assertJsonPath('status', 'success');
    expect($section->fresh()->title)->toBe('Our connected day');
    expect($section->fresh()->is_visible)->toBeFalse();
    expect(view('components.landing.features', ['cms' => $section->fresh()])->render())->toContain('Custom workflow');
});

it('seeds the redesigned CMS with bilingual public copy and no duplicate sections', function () {
    $this->seed(CmsSeeder::class);
    $this->seed(CmsSeeder::class);

    $sections = app(CmsService::class)->getAllSections();
    expect($sections->pluck('section_key')->all())->toBe(['hero', 'features', 'operations', 'programs', 'about', 'faq', 'contact', 'footer']);
    expect($sections->first()->getTranslation('title', 'en'))->toBe("Every school day.\nOne connected place.");
    expect($sections->first()->getTranslation('title', 'ar'))->not->toBe('القسم الرئيسي');
    expect($sections->firstWhere('section_key', 'faq')->content['items'])->toHaveCount(6);
    $this->assertDatabaseCount('cms_sections', 8);
    $this->assertDatabaseCount('cms_pages', 4);
});

it('preserves CMS edits visibility order and retired records when seeding again', function () {
    $page = CmsPage::create(['slug' => 'landing', 'type' => 'landing', 'title' => ['en' => 'Our site'], 'is_published' => true]);
    $section = $page->sections()->create([
        'section_key' => 'hero', 'title' => ['en' => 'Our school day', 'ar' => 'يوم مدرستنا'],
        'subtitle' => ['en' => 'Our introduction'], 'content' => ['custom' => 'keep'], 'sort_order' => 17, 'is_visible' => false,
    ]);
    $retired = $page->sections()->create(['section_key' => 'testimonials', 'content' => ['items' => [['name' => 'Keep history']]], 'sort_order' => 20]);
    $before = $section->fresh()->getAttributes();
    $this->seed(CmsSeeder::class);

    expect($section->fresh()->getAttributes())->toBe($before);
    expect($retired->fresh()->content)->toBe(['items' => [['name' => 'Keep history']]]);
    expect(app(CmsService::class)->getAllSections()->pluck('section_key')->all())->not->toContain('testimonials');
});

it('upgrades the old default layout without replacing a customized translation', function () {
    $page = CmsPage::create(['slug' => 'landing', 'title' => ['en' => 'Landing Page'], 'type' => 'landing', 'is_published' => true]);
    foreach (['hero', 'features', 'about', 'stats', 'programs', 'testimonials', 'faq', 'newsletter', 'contact', 'footer'] as $index => $key) {
        $page->sections()->create(['section_key' => $key, 'sort_order' => $index + 1]);
    }
    $hero = $page->sections()->where('section_key', 'hero')->first();
    $hero->update(['title' => ['en' => 'Hero Section', 'ar' => 'عنواننا الخاص']]);
    $this->seed(CmsSeeder::class);

    expect(app(CmsService::class)->getAllSections()->pluck('section_key')->all())->toBe(['hero', 'features', 'operations', 'programs', 'about', 'faq', 'contact', 'footer']);
    expect($hero->fresh()->getTranslation('title', 'en'))->toBe("Every school day.\nOne connected place.");
    expect($hero->fresh()->getTranslation('title', 'ar'))->toBe('عنواننا الخاص');
});

it('renders only visible CMS sections in their saved order and does not resurrect all hidden sections', function () {
    $this->seed(CmsSeeder::class);
    $service = app(CmsService::class);
    $sections = $service->getAllSections();
    foreach ($sections as $section) {
        $service->updateSection($section, ['is_visible' => false]);
    }
    view()->share('errors', new ViewErrorBag);
    $html = app(LandingController::class)->index()->render();
    expect($html)->not->toContain('id="hero"', 'id="operations"');

    $faq = $sections->firstWhere('section_key', 'faq');
    $hero = $sections->firstWhere('section_key', 'hero');
    $service->updateSection($faq, ['is_visible' => true, 'title' => ['en' => '<script>custom</script>']]);
    $service->updateSection($hero, ['is_visible' => true]);
    $service->reorderSections([$faq->id, $hero->id]);
    $html = app(LandingController::class)->index()->render();
    expect(strpos($html, 'id="faq"'))->toBeLessThan(strpos($html, 'id="hero"'));
    expect($html)->toContain('&lt;script&gt;custom&lt;/script&gt;')->not->toContain('<script>custom</script>', 'id="contact"');
});

it('renders CMS workflow items in both locales without trusting their icon or text', function (string $locale) {
    app()->setLocale($locale);
    $html = view('components.landing.features', ['cms' => (object) [
        'title' => null, 'subtitle' => null, 'content' => ['items' => [[
            'title_en' => 'Custom step', 'title_ar' => 'خطوة مخصصة', 'desc_en' => '<b>Custom</b>', 'desc_ar' => '<b>مخصص</b>',
            'chain_en' => 'Start → End', 'chain_ar' => 'بداية ← نهاية', 'icon' => '<script>bad</script>',
        ]]],
    ]])->render();
    expect($html)->toContain($locale === 'ar' ? 'خطوة مخصصة' : 'Custom step')
        ->toContain($locale === 'ar' ? '&lt;b&gt;مخصص&lt;/b&gt;' : '&lt;b&gt;Custom&lt;/b&gt;')
        ->not->toContain('<script>bad</script>');
})->with(['en', 'ar']);
