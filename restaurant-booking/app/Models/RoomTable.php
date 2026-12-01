<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RoomTable extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'area_id',
        'name_or_number',
        'capacity',
        'type',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }
}
