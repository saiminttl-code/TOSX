<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class YardBlock extends Model
{
    protected $fillable = ['code', 'bays', 'rows', 'tiers', 'notes'];

    public function containers(): HasMany
    {
        return $this->hasMany(Container::class);
    }

    public function capacity(): int
    {
        return $this->bays * $this->rows * $this->tiers;
    }
}
