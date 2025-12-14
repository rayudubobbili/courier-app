<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'quote_id',
        'vendor_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'pickup_address',
        'delivery_address',
        'total_amount',
        'status'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public static function generateBookingNumber(): string
    {
        do {
            $number = 'BK-' . strtoupper(uniqid());
        } while (self::where('booking_number', $number)->exists());

        return $number;
    }
}