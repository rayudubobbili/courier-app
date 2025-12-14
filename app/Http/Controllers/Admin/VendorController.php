<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::orderBy('name')->paginate(10);
        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vendors',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'estimated_time' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('vendors', 'public');
            $validated['logo'] = $path;
        }
        
        Vendor::create($validated);
        
        return redirect()->route('admin.vendors.index')
                       ->with('success', 'Vendor created successfully.');
    }

    public function edit(Vendor $vendor)
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:vendors,name,' . $vendor->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'estimated_time' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($vendor->logo) {
                Storage::disk('public')->delete($vendor->logo);
            }
            
            $path = $request->file('logo')->store('vendors', 'public');
            $validated['logo'] = $path;
        }
        
        $vendor->update($validated);
        
        return redirect()->route('admin.vendors.index')
                       ->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        // Check if vendor has related records
        if ($vendor->zones()->exists() || $vendor->bookings()->exists()) {
            return back()->with('error', 'Cannot delete vendor with existing zones or bookings.');
        }
        
        // Delete logo if exists
        if ($vendor->logo) {
            Storage::disk('public')->delete($vendor->logo);
        }
        
        $vendor->delete();
        
        return redirect()->route('admin.vendors.index')
                       ->with('success', 'Vendor deleted successfully.');
    }
}