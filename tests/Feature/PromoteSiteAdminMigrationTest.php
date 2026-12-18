<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;

function promoteSiteAdminMigration(): Migration
{
    return require database_path('migrations/2026_12_18_150122_promote_site_admin.php');
}

test('the account with the admin email becomes an admin', function () {
    config(['app.admin_email' => 'owner@example.com']);
    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $member = User::factory()->member()->create();

    promoteSiteAdminMigration()->up();

    expect($owner->fresh()->role)->toBe(UserRole::Admin)
        ->and($member->fresh()->role)->toBe(UserRole::Member);
});

test('the migration fails when no account uses the admin email yet', function () {
    config(['app.admin_email' => 'owner@example.com']);

    promoteSiteAdminMigration()->up();
})->throws(RuntimeException::class, 'No account uses the ADMIN_EMAIL address');

test('the migration changes nothing when no admin email is set', function () {
    config(['app.admin_email' => null]);
    $member = User::factory()->member()->create();

    promoteSiteAdminMigration()->up();

    expect($member->fresh()->role)->toBe(UserRole::Member);
});
