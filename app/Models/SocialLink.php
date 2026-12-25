<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'platform',
        'label',
        'display_value',
        'url',
        'icon_key',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    public function scopeFilledAndActive($query)
    {
        return $query->where('is_active', true)
            ->whereNotNull('url')
            ->where('url', '!=', '');
    }
}
