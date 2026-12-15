<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Container extends Model
{
    public const SIZES = [20 => "20'", 40 => "40'", 45 => "45'"];

    public const TYPES = [
        'GP' => 'Dry (GP)',
        'HC' => 'High Cube (HC)',
        'RF' => 'Reefer (RF)',
        'OT' => 'Open Top (OT)',
        'FR' => 'Flat Rack (FR)',
        'TK' => 'Tank (TK)',
    ];

    public const CATEGORIES = [
        'import' => 'Impor',
        'export' => 'Ekspor',
        'empty' => 'Empty (MT)',
        'storage' => 'Storage',
    ];

    public const CONDITIONS = ['sound' => 'Baik', 'damaged' => 'Rusak'];

    protected $fillable = [
        'number', 'size', 'type', 'line', 'full_empty', 'category', 'voyage_id',
        'gross_weight', 'seal_no', 'condition', 'status',
        'yard_block_id', 'bay', 'row', 'tier', 'gate_in_at', 'gate_out_at',
    ];

    protected function casts(): array
    {
        return [
            'gate_in_at' => 'datetime',
            'gate_out_at' => 'datetime',
        ];
    }

    public function voyage(): BelongsTo
    {
        return $this->belongsTo(Voyage::class);
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(YardBlock::class, 'yard_block_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(ContainerEvent::class)->latest('occurred_at')->latest('id');
    }

    public function inYard(): bool
    {
        return $this->status === 'in_yard';
    }

    public function location(): ?string
    {
        if (! $this->yard_block_id) {
            return null;
        }

        return sprintf('%s-%02d-%02d-%d', $this->block->code, $this->bay, $this->row, $this->tier);
    }

    public function dwellDays(): ?int
    {
        if (! $this->gate_in_at) {
            return null;
        }

        return (int) $this->gate_in_at->diffInDays($this->gate_out_at ?? now());
    }
}
