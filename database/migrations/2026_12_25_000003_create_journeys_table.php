<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('journeys', function (Blueprint $table) {
            $table->id();
            $table->string('year_range', 60);
            $table->string('title');
            $table->text('description');
            $table->string('category', 60)->default('Experience')->index();
            $table->integer('display_order')->default(0)->index();
            $table->string('status', 20)->default('published')->index();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('journeys');
    }
};
