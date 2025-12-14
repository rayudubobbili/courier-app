<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use App\Models\Vendor;
use App\Models\Country;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::with(['vendor', 'countries'])->paginate(10);
        return view('admin.zones.index', compact('zones'));
    }

    public function create()
    {
        $vendors = Vendor::where('is_active', true)->get();
        $countries = Country::where('is_active', true)->get();
        
        return view('admin.zones.create', compact('vendors', 'countries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'name' => 'required|string|max:255',
            'zone_number' => 'nullable|string|max:50',
            'base_price' => 'required|numeric|min:0',
            'country_ids' => 'required|array',
            'country_ids.*' => 'exists:countries,id',
        ]);
        
        $zone = Zone::create([
            'vendor_id' => $validated['vendor_id'],
            'name' => $validated['name'],
            'zone_number' => $validated['zone_number'],
            'base_price' => $validated['base_price'],
        ]);
        
        // Attach countries
        $zone->countries()->attach($validated['country_ids']);
        
        return redirect()->route('admin.zones.index')
                       ->with('success', 'Zone created successfully.');
    }

    public function edit(Zone $zone)
    {
        $vendors = Vendor::where('is_active', true)->get();
        $countries = Country::where('is_active', true)->get();
        $selectedCountries = $zone->countries->pluck('id')->toArray();
        
        return view('admin.zones.edit', compact('zone', 'vendors', 'countries', 'selectedCountries'));
    }

    public function update(Request $request, Zone $zone)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'name' => 'required|string|max:255',
            'zone_number' => 'nullable|string|max:50',
            'base_price' => 'required|numeric|min:0',
            'country_ids' => 'required|array',
            'country_ids.*' => 'exists:countries,id',
        ]);
        
        $zone->update([
            'vendor_id' => $validated['vendor_id'],
            'name' => $validated['name'],
            'zone_number' => $validated['zone_number'],
            'base_price' => $validated['base_price'],
        ]);
        
        // Sync countries
        $zone->countries()->sync($validated['country_ids']);
        
        return redirect()->route('admin.zones.index')
                       ->with('success', 'Zone updated successfully.');
    }

    public function destroy(Zone $zone)
    {
        // Check if zone has related weight rates
        if ($zone->weightRates()->exists()) {
            return back()->with('error', 'Cannot delete zone with existing weight rates.');
        }
        
        $zone->countries()->detach();
        $zone->delete();
        
        return redirect()->route('admin.zones.index')
                       ->with('success', 'Zone deleted successfully.');
    }
}