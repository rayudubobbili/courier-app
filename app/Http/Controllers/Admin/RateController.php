<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeightRate;
use App\Models\Vendor;
use App\Models\Zone;
use App\Models\ServiceType;
use Illuminate\Http\Request;

class RateController extends Controller
{
    public function index()
    {
        $rates = WeightRate::with(['vendor', 'zone', 'serviceType'])
                          ->orderBy('vendor_id')
                          ->orderBy('zone_id')
                          ->orderBy('weight')
                          ->paginate(15);
        
        return view('admin.rates.index', compact('rates'));
    }

    public function create()
    {
        $vendors = Vendor::where('is_active', true)->get();
        $serviceTypes = ServiceType::where('is_active', true)->get();
        
        return view('admin.rates.create', compact('vendors', 'serviceTypes'));
    }

    public function getZones($vendorId)
    {
        $zones = Zone::where('vendor_id', $vendorId)->get();
        return response()->json($zones);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'zone_id' => 'required|exists:zones,id',
            'service_type_id' => 'required|exists:service_types,id',
            'weight' => 'required|numeric|min:0.5',
            'price' => 'required|numeric|min:0',
            'transit_days' => 'required|integer|min:1',
        ]);
        
        // Check for duplicate
        $exists = WeightRate::where('vendor_id', $validated['vendor_id'])
                           ->where('zone_id', $validated['zone_id'])
                           ->where('service_type_id', $validated['service_type_id'])
                           ->where('weight', $validated['weight'])
                           ->exists();
        
        if ($exists) {
            return back()->with('error', 'Rate already exists for this combination.')
                        ->withInput();
        }
        
        WeightRate::create($validated);
        
        return redirect()->route('admin.rates.index')
                       ->with('success', 'Rate created successfully.');
    }

    public function edit(WeightRate $rate)
    {
        $vendors = Vendor::where('is_active', true)->get();
        $zones = Zone::where('vendor_id', $rate->vendor_id)->get();
        $serviceTypes = ServiceType::where('is_active', true)->get();
        
        return view('admin.rates.edit', compact('rate', 'vendors', 'zones', 'serviceTypes'));
    }

    public function update(Request $request, WeightRate $rate)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'zone_id' => 'required|exists:zones,id',
            'service_type_id' => 'required|exists:service_types,id',
            'weight' => 'required|numeric|min:0.5',
            'price' => 'required|numeric|min:0',
            'transit_days' => 'required|integer|min:1',
        ]);
        
        // Check for duplicate (excluding current rate)
        $exists = WeightRate::where('vendor_id', $validated['vendor_id'])
                           ->where('zone_id', $validated['zone_id'])
                           ->where('service_type_id', $validated['service_type_id'])
                           ->where('weight', $validated['weight'])
                           ->where('id', '!=', $rate->id)
                           ->exists();
        
        if ($exists) {
            return back()->with('error', 'Rate already exists for this combination.')
                        ->withInput();
        }
        
        $rate->update($validated);
        
        return redirect()->route('admin.rates.index')
                       ->with('success', 'Rate updated successfully.');
    }

    public function destroy(WeightRate $rate)
    {
        $rate->delete();
        
        return redirect()->route('admin.rates.index')
                       ->with('success', 'Rate deleted successfully.');
    }
}