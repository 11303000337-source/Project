<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dzongkhag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'coverage_areas',
        'delivery_charge',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'delivery_charge' => 'decimal:2',
    ];

    /**
     * Get the gewogs for this dzongkhag
     */
    public function gewogs(): HasMany
    {
        return $this->hasMany(Gewog::class);
    }

    /**
     * Get active gewogs
     */
    public function activeGewogs()
    {
        return $this->gewogs()->where('is_active', true);
    }
}
