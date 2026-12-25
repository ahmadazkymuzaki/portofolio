<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'display_order',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'display_order' => 'integer',
    ];

    public function skills()
    {
        return $this->hasMany(Skill::class)->orderBy('display_order');
    }

    public function visibleSkills()
    {
        return $this->hasMany(Skill::class)->where('is_visible', true)->orderBy('display_order');
    }
}
