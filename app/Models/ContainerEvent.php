<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerEvent extends Model
{
    public const TYPES = [
        'gate_in' => 'Gate In',
        'gate_out' => 'Gate Out',
        'yard_place' => 'Ditempatkan di yard',
        'yard_move' => 'Pindah lokasi (shifting)',
    ];

    protected $fillable = [
        'container_id', 'type', 'truck_no', 'driver_name', 'seal_no',
        'location_from', 'location_to', 'voyage_id', 'condition', 'notes', 'user_id', 'occurred_at',
    ];

    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
