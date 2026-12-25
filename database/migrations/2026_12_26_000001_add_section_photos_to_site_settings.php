<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const SECTIONS = ['hero', 'philosophy', 'contact'];

    public function up()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (self::SECTIONS as $section) {
                $table->foreignId("{$section}_bg_media_id")->nullable()->constrained('media')->nullOnDelete();
                $table->unsignedTinyInteger("{$section}_bg_dim")->default(35);
                $table->string("{$section}_bg_position", 10)->default('center');
            }
        });
    }

    public function down()
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (self::SECTIONS as $section) {
                $table->dropConstrainedForeignId("{$section}_bg_media_id");
                $table->dropColumn(["{$section}_bg_dim", "{$section}_bg_position"]);
            }
        });
    }
};
