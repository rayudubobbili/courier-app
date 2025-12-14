<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Country extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'type', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function zones(): BelongsToMany
    {
        return $this->belongsToMany(Zone::class, 'zone_country');
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }
}