<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('display_name');
            $table->string('monogram', 10)->default('AZ');
            $table->string('professional_title');
            $table->string('personal_headline');
            $table->string('headline_second_line')->default('Creating');
            $table->string('headline_accent')->default('Possibilities.');
            $table->text('short_bio');
            $table->longText('full_bio')->nullable();
            $table->foreignId('profile_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('location')->default('Indonesia');
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('current_position')->nullable();
            $table->string('company_name')->nullable();
            $table->text('positioning_items')->nullable();
            $table->json('education_items')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('profiles');
    }
};
