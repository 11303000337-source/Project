<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gewog extends Model
{
    use HasFactory;

    protected $fillable = [
        'dzongkhag_id',
        'name',
        'code',
        'coverage_areas',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the dzongkhag that owns this gewog
     */
    public function dzongkhag(): BelongsTo
    {
        return $this->belongsTo(Dzongkhag::class);
    }
}
