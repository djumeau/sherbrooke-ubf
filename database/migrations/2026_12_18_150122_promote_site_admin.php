<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Makes the account with the email in ADMIN_EMAIL (config app.admin_email) an Admin.
 * Register that account on the site before running this. Does nothing where ADMIN_EMAIL is not set.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $adminEmail = config('app.admin_email');

        if (blank($adminEmail)) {
            return;
        }

        $promoted = DB::table('users')
            ->where('email', $adminEmail)
            ->update(['role' => UserRole::Admin->value]);

        // Failing keeps the migration unrecorded, so it runs again once the account is registered.
        if ($promoted === 0) {
            throw new RuntimeException('No account uses the ADMIN_EMAIL address: register it on the site, then run the migrations again.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $adminEmail = config('app.admin_email');

        if (blank($adminEmail)) {
            return;
        }

        DB::table('users')
            ->where('email', $adminEmail)
            ->update(['role' => UserRole::Member->value]);
    }
};
