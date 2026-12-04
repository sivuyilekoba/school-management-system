<?php

use App\Enums\Role as RoleName;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('it seeds core data and creates the first administrator', function () {
    $this->artisan('school:setup', [
        '--email' => 'head@school.test',
        '--password' => 'correct-horse-battery',
        '--name' => 'Head Teacher',
    ])->assertSuccessful();

    expect(Role::query()->count())->toBe(count(RoleName::names()))
        ->and(Setting::query()->exists())->toBeTrue();

    $administrator = User::query()->where('email', 'head@school.test')->first();

    expect($administrator)->not->toBeNull()
        ->and($administrator->name)->toBe('Head Teacher')
        ->and($administrator->hasRole(RoleName::Administrator->value))->toBeTrue();
});

test('it does not duplicate the administrator or core data when run again', function () {
    $options = [
        '--email' => 'head@school.test',
        '--password' => 'correct-horse-battery',
    ];

    $this->artisan('school:setup', $options)->assertSuccessful();
    $this->artisan('school:setup', $options)->assertSuccessful();

    expect(User::query()->where('email', 'head@school.test')->count())->toBe(1)
        ->and(Role::query()->count())->toBe(count(RoleName::names()));
});

test('it succeeds without credentials so a deploy is not blocked', function () {
    $this->artisan('school:setup')->assertSuccessful();

    expect(User::query()->count())->toBe(0);
});
