<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'multiplier', 'description', 'is_active'];

    protected $casts = [
        'multiplier' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function weightRates(): HasMany
    {
        return $this->hasMany(WeightRate::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }
}