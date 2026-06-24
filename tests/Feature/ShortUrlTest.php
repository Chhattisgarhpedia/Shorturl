<?php

use App\Models\User;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('admin can create short urls', function () {

   $company = Company::factory()->create();

    $admin = User::factory()->create([
        'role' => 'admin',
        'company_id' => $company->id,
    ]);

    $this->actingAs($admin);

    $this->post('/short-urls', [
        'original_url' => 'https://google.com',
    ]);

    $this->assertDatabaseHas('short_urls', [
        'original_url' => 'https://google.com',
    ]);
});

it('member can create short urls', function () {

    $company = Company::factory()->create();

    $member = User::factory()->create([
        'role' => 'member',
        'company_id' => $company->id,
    ]);

    $this->actingAs($member);

    $this->post('/short-urls', [
        'original_url' => 'https://google.com',
    ]);

    $this->assertDatabaseHas('short_urls', [
        'original_url' => 'https://google.com',
    ]);
});

it('super admin cannot create short urls', function () {

    $superAdmin = User::factory()->create([
        'role' => 'super_admin',
    ]);

    $this->actingAs($superAdmin);

    $response = $this->post('/short-urls', [
        'original_url' => 'https://google.com',
    ]);

    $response->assertForbidden();
});