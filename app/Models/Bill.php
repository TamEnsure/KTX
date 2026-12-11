<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'month',
        'year',
        'electricity_old',
        'electricity_new',
        'water_old',
        'water_new',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'month' => 'integer',
            'year' => 'integer',
            'electricity_old' => 'integer',
            'electricity_new' => 'integer',
            'water_old' => 'integer',
            'water_new' => 'integer',
            'total_amount' => 'decimal:2',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
