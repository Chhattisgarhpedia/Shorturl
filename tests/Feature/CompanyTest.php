<?php

use App\Models\Company;
use App\Models\User;
use App\Models\ShortUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('admin sees only urls from own company', function () {

    $company1 = Company::factory()->create();
    $company2 = Company::factory()->create();

    $admin1 = User::factory()->create([
        'role' => 'admin',
        'company_id' => $company1->id,
    ]);

    $admin2 = User::factory()->create([
    'role' => 'admin',
    'company_id' => $company2->id,
    ]);

    ShortUrl::factory()->create([
        'company_id' => $company1->id,
         'user_id' => $admin1->id,
    ]);

    ShortUrl::factory()->create([
        'company_id' => $company2->id,
         'user_id' => $admin2->id,
    ]);

    $this->actingAs($admin1);

    $response = $this->get('/short-urls');

    $response->assertOk();

    expect($response->viewData('urls'))->toHaveCount(1);
});

it('member sees only their own urls', function () {

   $company1 = Company::factory()->create();

    $member1 = User::factory()->create([
        'role' => 'member',
        'company_id' => $company1->id,
    ]);

    $member2 = User::factory()->create([
        'role' => 'member',
        'company_id' => $company1->id,
    ]);

    ShortUrl::factory()->create([
        'user_id' => $member1->id,
        'company_id' => $company1->id,
    ]);

    ShortUrl::factory()->create([
        'user_id' => $member2->id,
        'company_id' => $company1->id,
    ]);

    $this->actingAs($member1);

    $response = $this->get('/short-urls');

    $response->assertOk();

    expect($response->viewData('urls'))->toHaveCount(1);
});
