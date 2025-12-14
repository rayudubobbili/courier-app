<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_number',
        'service_type',
        'weight',
        'country_id',
        'service_type_id',
        'quote_data',
        'status'
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'quote_data' => 'array',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    // Generate unique quote number
    public static function generateQuoteNumber(): string
    {
        do {
            $number = 'QT-' . strtoupper(uniqid());
        } while (self::where('quote_number', $number)->exists());

        return $number;
    }
}