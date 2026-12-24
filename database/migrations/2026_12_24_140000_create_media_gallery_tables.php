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
        Schema::create('media_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_fr');
            $table->timestamps();
        });

        Schema::create('media_items', function (Blueprint $table) {
            $table->id();
            // A category that still holds media can't be deleted.
            $table->foreignId('media_category_id')->constrained()->restrictOnDelete();
            // Values from App\Enums\MediaType.
            $table->string('type', 20);
            // Files on the private disk; App\Http\Controllers\MediaFileController serves them. For a video, its thumbnail.
            $table->string('path');
            $table->string('thumbnail_path');
            // Size in pixels of the full picture; null for an SVG illustration.
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            // The video's page on YouTube or Vimeo.
            $table->string('video_url', 500)->nullable();
            $table->string('alt_en', 500);
            $table->string('alt_fr', 500);
            $table->string('credit');
            // When it was chosen for the homepage; null when it isn't.
            $table->timestamp('featured_at')->nullable();
            $table->timestamps();
        });

        Schema::create('media_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name_en', 100);
            $table->string('name_fr', 100);
            $table->timestamps();
        });

        Schema::create('media_item_media_tag', function (Blueprint $table) {
            $table->foreignId('media_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['media_item_id', 'media_tag_id']);
        });

        Schema::create('media_people', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_item_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            // The language of the permission request (fr_CA or en_CA).
            $table->string('locale', 5);
            // Values from App\Enums\MediaPermission.
            $table->string('permission', 20)->default('pending');
            // SHA-256 of the token in the emailed link; the token itself is never stored.
            $table->string('token_hash', 64)->nullable()->unique();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('answered_at')->nullable();
            // True when a Leader or Admin recorded the answer, false when the person answered from the link.
            $table->boolean('recorded_by_hand')->default(false);
            $table->timestamps();

            $table->unique(['media_item_id', 'email']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_people');
        Schema::dropIfExists('media_item_media_tag');
        Schema::dropIfExists('media_tags');
        Schema::dropIfExists('media_items');
        Schema::dropIfExists('media_categories');
    }
};
