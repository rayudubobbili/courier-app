<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Quote;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(Quote $quote, Vendor $vendor)
    {
        // Find the vendor's rate in the quote
        $rates = $quote->quote_data['rates'] ?? [];
        $selectedRate = null;
        
        foreach ($rates as $rate) {
            if ($rate['vendor']['id'] == $vendor->id) {
                $selectedRate = $rate;
                break;
            }
        }
        
        if (!$selectedRate) {
            abort(404, 'Vendor rate not found for this quote');
        }
        
        return view('booking.create', compact('quote', 'vendor', 'selectedRate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'quote_id' => 'required|exists:quotes,id',
            'vendor_id' => 'required|exists:vendors,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'pickup_address' => 'required|string',
            'delivery_address' => 'required|string',
            'instructions' => 'nullable|string',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Get quote and vendor
            $quote = Quote::findOrFail($validated['quote_id']);
            $vendor = Vendor::findOrFail($validated['vendor_id']);
            
            // Find the selected rate
            $rates = $quote->quote_data['rates'] ?? [];
            $selectedRate = null;
            
            foreach ($rates as $rate) {
                if ($rate['vendor']['id'] == $vendor->id) {
                    $selectedRate = $rate;
                    break;
                }
            }
            
            if (!$selectedRate) {
                throw new \Exception('Selected vendor rate not found');
            }
            
            // Create booking
            $booking = Booking::create([
                'booking_number' => Booking::generateBookingNumber(),
                'quote_id' => $quote->id,
                'vendor_id' => $vendor->id,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'pickup_address' => $validated['pickup_address'],
                'delivery_address' => $validated['delivery_address'],
                'total_amount' => $selectedRate['final_price'],
                'status' => 'confirmed',
            ]);
            
            // Update quote status
            $quote->update(['status' => 'booked']);
            
            DB::commit();
            
            return redirect()->route('booking.confirmation', $booking)
                           ->with('success', 'Booking confirmed successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Booking failed: ' . $e->getMessage())
                        ->withInput();
        }
    }

    public function confirmation(Booking $booking)
    {
        return view('booking.confirmation', compact('booking'));
    }
}