<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\ServiceType;
use App\Models\Vendor;
use App\Models\WeightRate;
use App\Models\Quote;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuoteController extends Controller
{
    public function create()
    {
        $serviceTypes = ServiceType::where('is_active', true)->get();
        
        return view('quote.create', compact('serviceTypes'));
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'service_type' => 'required|in:domestic,international',
            'weight' => 'required|numeric|min:0.5',
            'country_id' => 'required_if:service_type,international|nullable|exists:countries,id',
            'city' => 'required_if:service_type,domestic|nullable|string|max:100',
            'service_type_id' => 'required|exists:service_types,id',
        ]);

        // Get base data
        $weight = $request->weight;
        $serviceType = ServiceType::find($request->service_type_id);
        $serviceTypeMultiplier = $serviceType->multiplier;

        // Calculate rates
        $rates = $this->calculateRates($request->all());

        // Create quote
        $quote = Quote::create([
            'quote_number' => Quote::generateQuoteNumber(),
            'service_type' => $request->service_type,
            'weight' => $weight,
            'country_id' => $request->service_type === 'international' ? $request->country_id : null,
            'service_type_id' => $request->service_type_id,
            'quote_data' => [
                'city' => $request->city ?? null,
                'service_type_name' => $serviceType->name,
                'rates' => $rates,
                'calculated_at' => now()->toDateTimeString(),
            ],
            'status' => 'pending',
        ]);

        return redirect()->route('quote.show', $quote);
    }

    private function calculateRates($data)
    {
        $weight = $data['weight'];
        $serviceTypeId = $data['service_type_id'];
        
        $rates = [];
        
        // Get all active vendors
        $vendors = Vendor::where('is_active', true)->get();
        
        foreach ($vendors as $vendor) {
            // Find applicable zones
            $zones = $this->getApplicableZones($vendor->id, $data);
            
            foreach ($zones as $zone) {
                // Find weight rate
                $weightRate = WeightRate::where('vendor_id', $vendor->id)
                    ->where('zone_id', $zone->id)
                    ->where('service_type_id', $serviceTypeId)
                    ->where('weight', '>=', $weight)
                    ->orderBy('weight')
                    ->first();
                
                if ($weightRate) {
                    $serviceType = ServiceType::find($serviceTypeId);
                    $finalPrice = $weightRate->price * $serviceType->multiplier;
                    
                    $rates[] = [
                        'vendor' => [
                            'id' => $vendor->id,
                            'name' => $vendor->name,
                            'logo' => $vendor->logo,
                            'description' => $vendor->description,
                            'estimated_time' => $vendor->estimated_time,
                        ],
                        'zone' => [
                            'id' => $zone->id,
                            'name' => $zone->name,
                            'zone_number' => $zone->zone_number,
                            'base_price' => $zone->base_price,
                        ],
                        'weight_rate' => [
                            'id' => $weightRate->id,
                            'weight' => $weightRate->weight,
                            'price' => $weightRate->price,
                            'transit_days' => $weightRate->transit_days,
                            'service_type' => [
                                'id' => $serviceType->id,
                                'name' => $serviceType->name,
                                'multiplier' => $serviceType->multiplier,
                            ],
                        ],
                        'final_price' => $finalPrice,
                        'transit_days' => $weightRate->transit_days,
                    ];
                }
            }
        }
        
        // Sort by final price
        usort($rates, function($a, $b) {
            return $a['final_price'] <=> $b['final_price'];
        });
        
        return $rates;
    }

    private function getApplicableZones($vendorId, $data)
    {
        if ($data['service_type'] === 'international') {
            return Zone::where('vendor_id', $vendorId)
                ->whereHas('countries', function($query) use ($data) {
                    $query->where('countries.id', $data['country_id']);
                })
                ->get();
        } else {
            // For domestic, get all domestic zones for the vendor
            return Zone::where('vendor_id', $vendorId)
                ->whereHas('countries', function($query) {
                    $query->where('type', 'domestic');
                })
                ->get();
        }
    }

    public function show(Quote $quote)
    {
        $rates = $quote->quote_data['rates'] ?? [];
        
        return view('quote.show', compact('quote', 'rates'));
    }

    public function getCountries(Request $request)
    {
        $type = $request->get('type', 'international');
        
        $countries = Country::where('type', $type)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);
            
        return response()->json($countries);
    }
}