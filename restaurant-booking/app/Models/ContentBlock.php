<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'page',
        'type',
        'title_en',
        'title_am',
        'body_en',
        'body_am',
        'image_url',
        'display_order',
        'is_active'
    ];
}
