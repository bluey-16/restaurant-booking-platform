<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class MenuItem extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'category_id',
        'name_en',
        'name_am',
        'description_en',
        'description_am',
        'price',
        'image_url',
        'is_available',
        'is_highlight',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'is_highlight' => 'boolean',
    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
