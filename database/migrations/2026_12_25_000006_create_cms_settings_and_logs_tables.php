<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('content_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 60)->unique();
            $table->string('section_label', 80);
            $table->string('heading');
            $table->text('subtitle')->nullable();
            $table->longText('description')->nullable();
            $table->json('structured_items')->nullable();
            $table->boolean('is_visible')->default(true)->index();
            $table->integer('display_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform', 60);
            $table->string('label', 100);
            $table->string('display_value')->nullable();
            $table->string('url')->nullable();
            $table->string('icon_key', 40)->nullable();
            $table->integer('display_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logo_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('favicon_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('primary_accent', 20)->default('#38BDF8');
            $table->string('accent_preset', 40)->default('electric-blue');
            $table->string('background_color', 20)->default('#090B0E');
            $table->string('typography', 60)->default('Manrope');
            $table->string('default_theme', 20)->default('dark');
            $table->string('website_status', 30)->default('online');
            $table->boolean('show_nav_about')->default(true);
            $table->boolean('show_nav_journey')->default(true);
            $table->boolean('show_nav_domains')->default(true);
            $table->boolean('show_nav_projects')->default(true);
            $table->boolean('show_nav_stack')->default(true);
            $table->boolean('show_nav_beyond')->default(true);
            $table->boolean('show_nav_philosophy')->default(true);
            $table->boolean('show_nav_contact')->default(true);
            $table->string('footer_title')->nullable();
            $table->string('footer_tagline')->nullable();
            $table->timestamps();
        });

        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 50)->unique();
            $table->string('site_title');
            $table->text('meta_description')->nullable();
            $table->string('keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->foreignId('og_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('twitter_card', 40)->default('summary_large_image');
            $table->string('robots_meta', 80)->default('index, follow');
            $table->text('custom_robots_txt')->nullable();
            $table->boolean('enable_person_schema')->default(true);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60)->index();
            $table->string('module', 60)->index();
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('seo_settings');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('content_sections');
    }
};
