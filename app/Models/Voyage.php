<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voyage extends Model
{
    public const STATUSES = [
        'planned' => 'Rencana',
        'berthed' => 'Sandar',
        'departed' => 'Berangkat',
    ];

    protected $fillable = ['vessel_id', 'voyage_no', 'berth', 'eta', 'etd', 'ata', 'atd', 'status'];

    protected function casts(): array
    {
        return [
            'eta' => 'datetime',
            'etd' => 'datetime',
            'ata' => 'datetime',
            'atd' => 'datetime',
        ];
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(Vessel::class);
    }

    public function containers(): HasMany
    {
        return $this->hasMany(Container::class);
    }

    public function label(): string
    {
        return $this->vessel->name.' / '.$this->voyage_no;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
