<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'eyebrow',
        'hero_title',
        'hero_description',
        'primary_button_label',
        'primary_button_url',
        'secondary_button_label',
        'secondary_button_url',
        'feature_items',
        'footer_note',
        'is_home',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'feature_items' => 'array',
            'is_home' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
