<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [

        // Website Identity
        'website_name',
        'website_tagline',
        'logo',
        'favicon',

        // Hero Banner Settings
        'hero_subtitle',
        'hero_heading',
        'hero_highlight',
        'hero_description',
        'hero_image',

        // Footer Content
        'footer_description',
        'footer_tagline',
        'footer_links',

        // Contact Details
        'footer_phone',
        'footer_email',
        'footer_address',
        'footer_map_url',

        // Copyright and Social Media
        'copyright_text',
        'footer_social_links',

    ];

    protected function casts(): array
    {
        return [
            'footer_links' => 'array',
            'footer_social_links' => 'array',
        ];
    }
}
