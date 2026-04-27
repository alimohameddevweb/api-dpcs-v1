<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerActivity extends Model
{
    protected $fillable = [
        'container_id', 'title',
        'status', 'activity_date', 'description',
    ];

    protected function casts(): array
    {
        return ['activity_date' => 'datetime'];
    }

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class);
    }
}
