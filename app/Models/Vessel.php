<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vessel extends Model
{
    protected $fillable = ['name', 'call_sign', 'imo', 'line'];

    public function voyages(): HasMany
    {
        return $this->hasMany(Voyage::class);
    }
}
