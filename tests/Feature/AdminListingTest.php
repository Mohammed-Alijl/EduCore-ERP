<?php

use App\Models\SystemData\Gender;
use App\Models\SystemData\Nationality;
use App\Models\SystemData\Religion;
use App\Models\SystemData\TypeBlood;
use App\Models\Users\Admin;
use App\Models\Users\Guardian;
use App\Models\Users\Student;
use Database\Factories\AdminFactory;
use Database\Factories\StudentFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([LocaleSessionRedirect::class, LaravelLocalizationRedirectFilter::class]);
    $admin = Admin::forceCreate(AdminFactory::new()->raw());
    $admin->assignRole(Role::create(['name' => 'Viewer', 'guard_name' => 'admin']));
    $this->actingAs($admin, 'admin');
});

it('renders the invoice listing and serves its server-side table', function () {
    auth('admin')->user()->givePermissionTo(Permission::create(['name' => 'view_invoices', 'guard_name' => 'admin']));

    $this->get(route('admin.Finance.invoices.index'))
        ->assertOk()
        ->assertViewIs('admin.Finance.invoices.index')
        ->assertDontSee('href="#addInvoiceModal"', false);

    $this->getJson(route('admin.Finance.invoices.datatable'), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()->assertJsonPath('data', []);
});

it('loads student detail lookups once per table request and keeps them out of the row payload', function () {
    auth('admin')->user()->givePermissionTo(Permission::create(['name' => 'view_students', 'guard_name' => 'admin']));

    Gender::create(['name' => ['en' => 'Female']]);
    $nationality = Nationality::create(['name' => ['en' => 'Jordanian']]);
    $religion = Religion::create(['name' => ['en' => 'Islam']]);
    $blood = TypeBlood::create(['name' => 'AB+']);
    Guardian::create([
        'email' => 'guardian@example.com',
        'password' => 'password',
        'name_father' => ['en' => 'Ali'],
        'name_mother' => ['en' => 'Sara'],
        'national_id_father' => '1234567890',
        'phone_father' => '1234567890',
        'job_father' => ['en' => 'Teacher'],
        'address_father' => 'Amman',
        'nationality_father_id' => $nationality->id,
        'nationality_mother_id' => $nationality->id,
        'religion_father_id' => $religion->id,
        'religion_mother_id' => $religion->id,
        'blood_type_father_id' => $blood->id,
        'blood_type_mother_id' => $blood->id,
    ]);
    foreach (StudentFactory::new()->count(3)->raw() as $attributes) {
        Student::create($attributes);
    }

    DB::enableQueryLog();
    $response = $this->getJson(route('admin.Users.students.index'), ['X-Requested-With' => 'XMLHttpRequest']);
    $queries = collect(DB::getQueryLog())->pluck('query');
    DB::disableQueryLog();

    $response->assertOk()->assertJsonCount(3, 'data');
    expect($response->json('data.0.actions'))->toContain('data-blood_type="AB+"');
    foreach (['genders', 'nationalities', 'type_bloods', 'religions'] as $table) {
        expect($queries->filter(fn (string $sql) => str_contains($sql, $table)))->toHaveCount(1);
    }
    foreach (['gender', 'nationality', 'blood_type', 'religion'] as $key) {
        $response->assertJsonMissingPath("data.0.$key");
    }
});
