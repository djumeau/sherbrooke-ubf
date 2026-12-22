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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            // Values from App\Enums\InquiryCategory.
            $table->string('category', 40);
            $table->text('message');
            // The page language the visitor wrote from (fr_CA or en_CA); the reply is sent in it.
            $table->string('locale', 5);
            // When an admin first opened the inquiry on the dashboard.
            $table->timestamp('read_at')->nullable();
            $table->boolean('responded')->default(false);
            $table->timestamp('responded_at')->nullable();
            $table->text('response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
