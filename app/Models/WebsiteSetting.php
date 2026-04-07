<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_tagline',
        'support_email',
        'support_phone',
        'address',
        'currency_code',
        'currency_symbol',
        'is_store_open',
    ];

    protected function casts(): array
    {
        return [
            'is_store_open' => 'boolean',
        ];
    }
}
