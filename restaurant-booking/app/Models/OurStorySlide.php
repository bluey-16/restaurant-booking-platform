<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OurStorySlide extends Model
{
    protected $fillable = [
        'image_path',
        'title_en',
        'title_am',
        'text_en',
        'text_am',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
