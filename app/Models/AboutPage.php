<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        'title',

        // Banner fields
        'banner_heading',
        'banner_subtitle',
        'banner_image',
        'banner_alt',

        // Introduction fields
        'intro_subtitle',
        'intro_heading',
        'intro',
        'intro_image',
        'intro_image_alt',

        // Dynamic content sections
        'sections',

        // Publishing status
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'is_published' => 'boolean',
        ];
    }
}