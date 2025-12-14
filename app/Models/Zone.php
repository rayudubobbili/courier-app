<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = ['vendor_id', 'name', 'zone_number', 'base_price'];

    protected $casts = [
        'base_price' => 'decimal:2',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'zone_country');
    }

    public function weightRates(): HasMany
    {
        return $this->hasMany(WeightRate::class);
    }
}