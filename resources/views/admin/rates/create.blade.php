@extends('layouts.admin')

@section('title', isset($rate) ? 'Edit Rate' : 'Create Rate')
@section('page-title', isset($rate) ? 'Edit Shipping Rate' : 'Create New Shipping Rate')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('admin.rates.index') }}" 
           class="inline-flex items-center text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left mr-2"></i> Back to Rates
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft p-8">
        <form action="{{ isset($rate) ? route('admin.rates.update', $rate) : route('admin.rates.store') }}" 
              method="POST" 
              id="rateForm">
            @csrf
            @if(isset($rate))
                @method('PUT')
            @endif
            
            <div class="space-y-8">
                <!-- Rate Configuration -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b flex items-center">
                        <i class="fas fa-cog mr-3 text-indigo-600"></i>
                        Rate Configuration
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Vendor Selection -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Vendor <span class="text-red-500">*</span>
                            </label>
                            <select name="vendor_id" id="vendor_id" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    required>
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" 
                                            {{ old('vendor_id', $rate->vendor_id ?? request()->get('vendor')) == $vendor->id ? 'selected' : '' }}>
                                        {{ $vendor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vendor_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Zone Selection (dynamic based on vendor) -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Zone <span class="text-red-500">*</span>
                            </label>
                            <select name="zone_id" id="zone_id" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    required
                                    {{ !isset($rate) && !old('vendor_id') ? 'disabled' : '' }}>
                                <option value="">Select Zone</option>
                                @if(isset($rate) || old('vendor_id'))
                                    @php
                                        $selectedVendorId = isset($rate) ? $rate->vendor_id : old('vendor_id');
                                        $vendorZones = \App\Models\Zone::where('vendor_id', $selectedVendorId)->get();
                                    @endphp
                                    @foreach($vendorZones as $zone)
                                        <option value="{{ $zone->id }}" 
                                                {{ old('zone_id', $rate->zone_id ?? '') == $zone->id ? 'selected' : '' }}>
                                            {{ $zone->name }} ({{ $zone->zone_number ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('zone_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <div id="zoneLoading" class="hidden mt-2">
                                <div class="flex items-center text-gray-500">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>
                                    Loading zones...
                                </div>
                            </div>
                        </div>
                        
                        <!-- Service Type Selection -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Service Type <span class="text-red-500">*</span>
                            </label>
                            <select name="service_type_id" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    required>
                                <option value="">Select Service Type</option>
                                @foreach($serviceTypes as $serviceType)
                                    <option value="{{ $serviceType->id }}" 
                                            data-multiplier="{{ $serviceType->multiplier }}"
                                            {{ old('service_type_id', $rate->service_type_id ?? '') == $serviceType->id ? 'selected' : '' }}>
                                        {{ $serviceType->name }} ({{ $serviceType->multiplier }}x multiplier)
                                    </option>
                                @endforeach
                            </select>
                            @error('service_type_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Weight -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Weight (kg) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="weight" step="0.5" min="0.5" 
                                       value="{{ old('weight', $rate->weight ?? '0.5') }}"
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                       required>
                                <span class="absolute right-4 top-3 text-gray-500">kg</span>
                            </div>
                            <p class="text-gray-500 text-sm mt-1">Minimum 0.5 kg</p>
                            @error('weight')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Price -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Price ($) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-500">$</span>
                                <input type="number" name="price" step="0.01" min="0" 
                                       value="{{ old('price', $rate->price ?? '0.00') }}"
                                       class="w-full pl-8 pr-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                       required>
                            </div>
                            @error('price')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Transit Days -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Transit Days <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="transit_days" min="1" max="30" 
                                       value="{{ old('transit_days', $rate->transit_days ?? '1') }}"
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                       required>
                                <span class="absolute right-4 top-3 text-gray-500">days</span>
                            </div>
                            <p class="text-gray-500 text-sm mt-1">Estimated delivery time</p>
                            @error('transit_days')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Price Preview -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b flex items-center">
                        <i class="fas fa-calculator mr-3 text-green-600"></i>
                        Price Preview
                    </h3>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="text-center">
                                <p class="text-gray-500 text-sm">Base Price</p>
                                <p id="basePrice" class="text-2xl font-bold text-gray-800">$0.00</p>
                            </div>
                            <div class="text-center">
                                <p class="text-gray-500 text-sm">Service Multiplier</p>
                                <p id="multiplier" class="text-2xl font-bold text-blue-600">1.00x</p>
                            </div>
                            <div class="text-center">
                                <p class="text-gray-500 text-sm">Final Price</p>
                                <p id="finalPrice" class="text-3xl font-bold text-green-600">$0.00</p>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <p class="text-gray-600 text-sm">
                                <i class="fas fa-info-circle mr-2"></i>
                                Final price = Base Price × Service Multiplier
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Existing Rates Warning -->
                <div id="existingRatesWarning" class="hidden">
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    <strong>Warning:</strong> A rate already exists for this vendor, zone, service type, and weight combination.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="pt-6 border-t">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" 
                            class="flex-1 bg-indigo-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i>
                            {{ isset($rate) ? 'Update Rate' : 'Create Rate' }}
                        </button>
                        <a href="{{ route('admin.rates.index') }}" 
                           class="flex-1 bg-gray-200 text-gray-800 py-4 rounded-lg text-lg font-semibold hover:bg-gray-300 transition-all text-center flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('rateForm');
        const vendorSelect = document.getElementById('vendor_id');
        const zoneSelect = document.getElementById('zone_id');
        const serviceTypeSelect = form.querySelector('select[name="service_type_id"]');
        const weightInput = form.querySelector('input[name="weight"]');
        const priceInput = form.querySelector('input[name="price"]');
        const existingRatesWarning = document.getElementById('existingRatesWarning');
        
        // Elements for price preview
        const basePriceElement = document.getElementById('basePrice');
        const multiplierElement = document.getElementById('multiplier');
        const finalPriceElement = document.getElementById('finalPrice');
        
        // Load zones when vendor changes
        if (vendorSelect) {
            vendorSelect.addEventListener('change', function() {
                const vendorId = this.value;
                
                if (!vendorId) {
                    zoneSelect.innerHTML = '<option value="">Select Zone</option>';
                    zoneSelect.disabled = true;
                    return;
                }
                
                // Show loading
                const zoneLoading = document.getElementById('zoneLoading');
                zoneLoading.classList.remove('hidden');
                zoneSelect.disabled = true;
                
                // Fetch zones for selected vendor
                fetch(`/api/zones/${vendorId}`)
                    .then(response => response.json())
                    .then(zones => {
                        zoneSelect.innerHTML = '<option value="">Select Zone</option>';
                        zones.forEach(zone => {
                            const option = document.createElement('option');
                            option.value = zone.id;
                            option.textContent = `${zone.name} (${zone.zone_number || 'N/A'})`;
                            zoneSelect.appendChild(option);
                        });
                        
                        zoneSelect.disabled = false;
                        zoneLoading.classList.add('hidden');
                        
                        // Trigger check for existing rates
                        checkExistingRate();
                    })
                    .catch(error => {
                        console.error('Error loading zones:', error);
                        zoneLoading.classList.add('hidden');
                        zoneSelect.disabled = true;
                    });
            });
        }
        
        // Update price preview
        function updatePricePreview() {
            const price = parseFloat(priceInput.value) || 0;
            const multiplier = parseFloat(serviceTypeSelect.selectedOptions[0]?.dataset.multiplier) || 1;
            const finalPrice = price * multiplier;
            
            basePriceElement.textContent = `$${price.toFixed(2)}`;
            multiplierElement.textContent = `${multiplier.toFixed(2)}x`;
            finalPriceElement.textContent = `$${finalPrice.toFixed(2)}`;
        }
        
        // Check for existing rate
        function checkExistingRate() {
            const vendorId = vendorSelect.value;
            const zoneId = zoneSelect.value;
            const serviceTypeId = serviceTypeSelect.value;
            const weight = weightInput.value;
            
            if (!vendorId || !zoneId || !serviceTypeId || !weight) {
                existingRatesWarning.classList.add('hidden');
                return;
            }
            
            // Check if rate already exists (excluding current rate if editing)
            const rateId = {{ $rate->id ?? 'null' }};
            const params = new URLSearchParams({
                vendor_id: vendorId,
                zone_id: zoneId,
                service_type_id: serviceTypeId,
                weight: weight,
                exclude_id: rateId
            });
            
            fetch(`/api/rates/check?${params}`)
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        existingRatesWarning.classList.remove('hidden');
                    } else {
                        existingRatesWarning.classList.add('hidden');
                    }
                });
        }
        
        // Add event listeners for price preview
        if (priceInput) {
            priceInput.addEventListener('input', updatePricePreview);
        }
        
        if (serviceTypeSelect) {
            serviceTypeSelect.addEventListener('change', updatePricePreview);
        }
        
        // Add event listeners for existing rate check
        [vendorSelect, zoneSelect, serviceTypeSelect, weightInput].forEach(element => {
            if (element) {
                element.addEventListener('change', checkExistingRate);
                element.addEventListener('input', checkExistingRate);
            }
        });
        
        // Initialize price preview
        updatePricePreview();
        
        // Form validation
        form.addEventListener('submit', function(e) {
            // Check for existing rates one more time
            checkExistingRate();
            
            if (existingRatesWarning && !existingRatesWarning.classList.contains('hidden')) {
                const proceed = confirm('A rate already exists for this combination. Are you sure you want to continue?');
                if (!proceed) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Basic validation
            if (!vendorSelect.value) {
                e.preventDefault();
                alert('Please select a vendor');
                vendorSelect.focus();
                return false;
            }
            
            if (!zoneSelect.value) {
                e.preventDefault();
                alert('Please select a zone');
                zoneSelect.focus();
                return false;
            }
            
            const weight = parseFloat(weightInput.value);
            if (!weight || weight < 0.5) {
                e.preventDefault();
                alert('Weight must be at least 0.5 kg');
                weightInput.focus();
                return false;
            }
            
            const price = parseFloat(priceInput.value);
            if (!price || price < 0) {
                e.preventDefault();
                alert('Please enter a valid price');
                priceInput.focus();
                return false;
            }
            
            const transitDays = form.querySelector('input[name="transit_days"]').value;
            if (!transitDays || transitDays < 1) {
                e.preventDefault();
                alert('Transit days must be at least 1');
                return false;
            }
        });
        
        // Auto-fill zone if vendor is pre-selected
        if (vendorSelect.value) {
            vendorSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
@endsection