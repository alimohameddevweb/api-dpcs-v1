<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Container extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'container_no', 'manifest_no', 'bl_number',
        'vessel_name', 'voyage_no', 'berth',
        'arrival_date', 'departure_date',
        'size', 'type', 'weight',
        'origin_country', 'destination',
        'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'arrival_date'   => 'date',
            'departure_date' => 'date',
            'weight'         => 'decimal:2',
        ];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ContainerActivity::class)
            ->orderBy('activity_date');
    }
}
