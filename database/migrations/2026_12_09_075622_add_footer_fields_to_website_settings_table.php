<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->text('footer_description')->nullable();
            $table->string('footer_tagline')->nullable();

            $table->json('footer_links')->nullable();

            $table->string('footer_phone')->nullable();
            $table->string('footer_email')->nullable();
            $table->text('footer_address')->nullable();
            $table->text('footer_map_url')->nullable();

            $table->string('copyright_text')->nullable();

            $table->json('footer_social_links')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_description',
                'footer_tagline',
                'footer_links',
                'footer_phone',
                'footer_email',
                'footer_address',
                'footer_map_url',
                'copyright_text',
                'footer_social_links',
            ]);
        });
    }
};
