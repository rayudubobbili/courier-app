@extends('layouts.admin')

@section('title', isset($zone) ? 'Edit Zone' : 'Create Zone')
@section('page-title', isset($zone) ? 'Edit Zone' : 'Create New Zone')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('admin.zones.index') }}" 
           class="inline-flex items-center text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left mr-2"></i> Back to Zones
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft p-8">
        <form action="{{ isset($zone) ? route('admin.zones.update', $zone) : route('admin.zones.store') }}" 
              method="POST" 
              id="zoneForm">
            @csrf
            @if(isset($zone))
                @method('PUT')
            @endif
            
            <div class="space-y-8">
                <!-- Zone Information -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b flex items-center">
                        <i class="fas fa-info-circle mr-3 text-indigo-600"></i>
                        Zone Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Vendor Selection -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Vendor <span class="text-red-500">*</span>
                            </label>
                            <select name="vendor_id" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    required>
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" 
                                            {{ old('vendor_id', $zone->vendor_id ?? '') == $vendor->id ? 'selected' : '' }}>
                                        {{ $vendor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vendor_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Zone Name -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Zone Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $zone->name ?? '') }}"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                required
                                placeholder="e.g., Zone A - Americas">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Zone Number -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">Zone Number</label>
                            <input type="text" name="zone_number" value="{{ old('zone_number', $zone->zone_number ?? '') }}"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                placeholder="e.g., ZN-001">
                            <p class="text-gray-500 text-sm mt-1">Optional identifier</p>
                        </div>
                        
                        <!-- Base Price -->
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Base Price <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-500">$</span>
                                <input type="number" name="base_price" step="0.01" min="0" 
                                       value="{{ old('base_price', $zone->base_price ?? '0.00') }}"
                                       class="w-full pl-8 pr-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                       required>
                            </div>
                            <p class="text-gray-500 text-sm mt-1">Starting price for this zone</p>
                            @error('base_price')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Countries Selection -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b flex items-center">
                        <i class="fas fa-globe mr-3 text-green-600"></i>
                        Assign Countries
                    </h3>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2 font-medium">
                            Select Countries <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center mb-4">
                            <input type="text" id="countrySearch" 
                                   placeholder="Search countries..."
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                        </div>
                        
                        <!-- Country Type Tabs -->
                        <div class="mb-6">
                            <div class="border-b border-gray-200">
                                <nav class="flex space-x-8">
                                    <button type="button" 
                                            class="country-type-tab py-2 px-1 border-b-2 font-medium text-sm"
                                            data-type="all">
                                        All Countries
                                    </button>
                                    <button type="button" 
                                            class="country-type-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700"
                                            data-type="international">
                                        International
                                    </button>
                                    <button type="button" 
                                            class="country-type-tab py-2 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700"
                                            data-type="domestic">
                                        Domestic
                                    </button>
                                </nav>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Countries Grid -->
                    <div class="border rounded-lg p-4 max-h-96 overflow-y-auto">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="countriesContainer">
                            @foreach($countries as $country)
                            <div class="country-item flex items-center p-3 border rounded-lg hover:bg-gray-50 transition-colors"
                                 data-type="{{ $country->type }}"
                                 data-name="{{ strtolower($country->name) }}">
                                <input type="checkbox" 
                                       name="country_ids[]" 
                                       value="{{ $country->id }}"
                                       id="country_{{ $country->id }}"
                                       class="h-5 w-5 text-indigo-600 rounded focus:ring-indigo-500"
                                       {{ in_array($country->id, $selectedCountries ?? []) ? 'checked' : '' }}>
                                <label for="country_{{ $country->id }}" class="ml-3 flex-1 cursor-pointer">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <span class="font-medium text-gray-800">{{ $country->name }}</span>
                                            <span class="text-gray-500 text-sm ml-2">({{ $country->code }})</span>
                                        </div>
                                        <span class="px-2 py-1 text-xs rounded-full {{ $country->type === 'international' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                            {{ $country->type }}
                                        </span>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        
                        @if($countries->isEmpty())
                        <div class="text-center py-8">
                            <i class="fas fa-globe text-3xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500">No countries available</p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <div>
                            <span id="selectedCount" class="font-medium text-indigo-600">0</span>
                            <span class="text-gray-600"> countries selected</span>
                        </div>
                        <div>
                            <button type="button" id="selectAll" class="text-sm text-indigo-600 hover:text-indigo-800">
                                Select All
                            </button>
                            <button type="button" id="deselectAll" class="text-sm text-gray-600 hover:text-gray-800 ml-4">
                                Deselect All
                            </button>
                        </div>
                    </div>
                    
                    @error('country_ids')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="pt-6 border-t">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" 
                            class="flex-1 bg-indigo-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i>
                            {{ isset($zone) ? 'Update Zone' : 'Create Zone' }}
                        </button>
                        <a href="{{ route('admin.zones.index') }}" 
                           class="flex-1 bg-gray-200 text-gray-800 py-4 rounded-lg text-lg font-semibold hover:bg-gray-300 transition-all text-center flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .country-type-tab.active {
        border-color: #4f46e5;
        color: #4f46e5;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('zoneForm');
        const countrySearch = document.getElementById('countrySearch');
        const countryItems = document.querySelectorAll('.country-item');
        const countryTabs = document.querySelectorAll('.country-type-tab');
        const selectAllBtn = document.getElementById('selectAll');
        const deselectAllBtn = document.getElementById('deselectAll');
        const selectedCountSpan = document.getElementById('selectedCount');
        
        // Initialize tab functionality
        countryTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const type = this.dataset.type;
                
                // Update active tab
                countryTabs.forEach(t => t.classList.remove('active', 'border-indigo-500', 'text-indigo-600'));
                this.classList.add('active', 'border-indigo-500', 'text-indigo-600');
                
                // Filter countries
                countryItems.forEach(item => {
                    if (type === 'all') {
                        item.style.display = '';
                    } else {
                        if (item.dataset.type === type) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    }
                });
            });
        });
        
        // Set first tab as active
        if (countryTabs[0]) {
            countryTabs[0].classList.add('active', 'border-indigo-500', 'text-indigo-600');
        }
        
        // Search functionality
        if (countrySearch) {
            countrySearch.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                
                countryItems.forEach(item => {
                    const countryName = item.dataset.name;
                    if (countryName.includes(searchTerm)) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }
        
        // Select All / Deselect All
        if (selectAllBtn) {
            selectAllBtn.addEventListener('click', function() {
                const visibleItems = Array.from(countryItems).filter(item => item.style.display !== 'none');
                visibleItems.forEach(item => {
                    const checkbox = item.querySelector('input[type="checkbox"]');
                    if (checkbox) checkbox.checked = true;
                });
                updateSelectedCount();
            });
        }
        
        if (deselectAllBtn) {
            deselectAllBtn.addEventListener('click', function() {
                const visibleItems = Array.from(countryItems).filter(item => item.style.display !== 'none');
                visibleItems.forEach(item => {
                    const checkbox = item.querySelector('input[type="checkbox"]');
                    if (checkbox) checkbox.checked = false;
                });
                updateSelectedCount();
            });
        }
        
        // Update selected count
        function updateSelectedCount() {
            const checkedBoxes = document.querySelectorAll('input[name="country_ids[]"]:checked');
            selectedCountSpan.textContent = checkedBoxes.length;
        }
        
        // Update count on checkbox change
        countryItems.forEach(item => {
            const checkbox = item.querySelector('input[type="checkbox"]');
            if (checkbox) {
                checkbox.addEventListener('change', updateSelectedCount);
            }
        });
        
        // Initialize count
        updateSelectedCount();
        
        // Form validation
        form.addEventListener('submit', function(e) {
            const vendorSelect = form.querySelector('select[name="vendor_id"]');
            const zoneName = form.querySelector('input[name="name"]');
            const basePrice = form.querySelector('input[name="base_price"]');
            const countryCheckboxes = document.querySelectorAll('input[name="country_ids[]"]:checked');
            
            if (!vendorSelect.value) {
                e.preventDefault();
                alert('Please select a vendor');
                vendorSelect.focus();
                return false;
            }
            
            if (!zoneName.value.trim()) {
                e.preventDefault();
                alert('Zone name is required');
                zoneName.focus();
                return false;
            }
            
            if (!basePrice.value || parseFloat(basePrice.value) < 0) {
                e.preventDefault();
                alert('Please enter a valid base price');
                basePrice.focus();
                return false;
            }
            
            if (countryCheckboxes.length === 0) {
                e.preventDefault();
                alert('Please select at least one country');
                return false;
            }
        });
        
        // Auto-generate zone number if empty
        const zoneNumberInput = form.querySelector('input[name="zone_number"]');
        const zoneNameInput = form.querySelector('input[name="name"]');
        
        if (zoneNumberInput && zoneNameInput && !zoneNumberInput.value) {
            zoneNameInput.addEventListener('blur', function() {
                if (!zoneNumberInput.value && this.value) {
                    // Generate a simple zone number from name
                    const prefix = 'ZN';
                    const random = Math.floor(Math.random() * 900) + 100; // 100-999
                    zoneNumberInput.value = `${prefix}-${random}`;
                }
            });
        }
    });
</script>
@endpush
@endsection