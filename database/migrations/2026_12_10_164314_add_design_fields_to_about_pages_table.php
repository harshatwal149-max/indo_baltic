<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_pages', function (Blueprint $table) {
            $table->string('banner_heading')->nullable();
            $table->text('banner_subtitle')->nullable();
            $table->string('intro_subtitle')->nullable();
            $table->string('intro_heading')->nullable();
            $table->string('intro_image')->nullable();
            $table->string('intro_image_alt')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('about_pages', function (Blueprint $table) {
            $table->dropColumn([
                'banner_heading',
                'banner_subtitle',
                'intro_subtitle',
                'intro_heading',
                'intro_image',
                'intro_image_alt',
            ]);
        });
    }
};