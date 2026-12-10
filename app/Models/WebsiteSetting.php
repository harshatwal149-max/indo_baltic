<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'website_name',
        'website_tagline',
        'logo',
        'favicon',
        'footer_description',
        'footer_tagline',
        'footer_links',
        'footer_phone',
        'footer_email',
        'footer_address',
        'footer_map_url',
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
