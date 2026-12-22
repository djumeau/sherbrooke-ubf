<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // The language of the emails sent to the account (fr_CA or en_CA), set when an Admin creates it.
            $table->string('locale', 5)->nullable()->after('email');
            // When an Admin suspended the account; a suspended account cannot sign in.
            $table->timestamp('suspended_at')->nullable()->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['locale', 'suspended_at']);
        });
    }
};
