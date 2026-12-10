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
        Schema::table('website_settings', function (Blueprint $table) {

            // Hero Banner Settings
            $table->string('hero_subtitle')->nullable();

            $table->string('hero_heading')->nullable();

            $table->string('hero_highlight')->nullable();

            $table->text('hero_description')->nullable();

            $table->string('hero_image')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {

            $table->dropColumn([
                'hero_subtitle',
                'hero_heading',
                'hero_highlight',
                'hero_description',
                'hero_image',
            ]);

        });
    }
};
