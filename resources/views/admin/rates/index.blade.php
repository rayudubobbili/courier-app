@extends('layouts.admin')

@section('title', 'Manage Rates')
@section('page-title', 'Shipping Rates Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Shipping Rates</h1>
            <p class="text-gray-600">Configure and manage shipping rates for all carriers</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.rates.create') }}" 
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition-all flex items-center shadow-md hover:shadow-lg">
                <i class="fas fa-plus mr-2"></i> Add New Rate
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center mr-4">
                    <i class="fas fa-dollar-sign text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Rates</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\WeightRate::count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mr-4">
                    <i class="fas fa-truck text-green-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Active Vendors</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Vendor::where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                    <i class="fas fa-globe text-blue-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Zones</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Zone::count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center mr-4">
                    <i class="fas fa-box text-purple-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Service Types</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\ServiceType::count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-soft p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-gray-700 mb-2">Vendor</label>
                <select id="vendorFilter" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                    <option value="">All Vendors</option>
                    @foreach(\App\Models\Vendor::all() as $vendor)
                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Service Type</label>
                <select id="serviceTypeFilter" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                    <option value="">All Services</option>
                    @foreach(\App\Models\ServiceType::all() as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Max Weight (kg)</label>
                <input type="number" id="weightFilter" placeholder="Filter by weight..." 
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Max Price</label>
                <input type="number" id="priceFilter" placeholder="Filter by price..." 
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>
        </div>
    </div>

    <!-- Rates Table -->
    <div class="bg-white rounded-xl shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Vendor</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Zone</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Service Type</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Weight</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Price</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Transit Days</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="ratesTableBody">
                    @forelse($rates as $rate)
                    <tr class="hover:bg-gray-50 transition-colors rate-row" 
                        data-vendor="{{ $rate->vendor_id }}"
                        data-service="{{ $rate->service_type_id }}"
                        data-weight="{{ $rate->weight }}"
                        data-price="{{ $rate->price }}">
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                @if($rate->vendor->logo)
                                    <img src="{{ asset('storage/' . $rate->vendor->logo) }}" 
                                         alt="{{ $rate->vendor->name }}" 
                                         class="w-10 h-10 rounded-lg object-cover mr-3">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center mr-3">
                                        <span class="text-gray-600 font-bold text-sm">{{ substr($rate->vendor->name, 0, 2) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-medium text-gray-800">{{ $rate->vendor->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $rate->vendor->estimated_time }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center mr-2">
                                    <i class="fas fa-globe text-indigo-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $rate->zone->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $rate->zone->zone_number ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-lg {{ $rate->serviceType->multiplier > 1 ? 'bg-red-100' : ($rate->serviceType->multiplier < 1 ? 'bg-green-100' : 'bg-blue-100') }} flex items-center justify-center mr-2">
                                    @if($rate->serviceType->name === 'Medicine')
                                        <i class="fas fa-prescription-bottle {{ $rate->serviceType->multiplier > 1 ? 'text-red-600' : 'text-blue-600' }} text-sm"></i>
                                    @elseif($rate->serviceType->name === 'Electronics')
                                        <i class="fas fa-laptop {{ $rate->serviceType->multiplier > 1 ? 'text-red-600' : 'text-blue-600' }} text-sm"></i>
                                    @else
                                        <i class="fas fa-box {{ $rate->serviceType->multiplier > 1 ? 'text-red-600' : 'text-blue-600' }} text-sm"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $rate->serviceType->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $rate->serviceType->multiplier }}x multiplier</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <i class="fas fa-weight-hanging text-gray-400 mr-2"></i>
                                <span class="font-bold text-gray-800">{{ $rate->weight }} kg</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <i class="fas fa-dollar-sign text-green-500 mr-1"></i>
                                <span class="text-2xl font-bold text-green-600">{{ number_format($rate->price, 2) }}</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Total: ${{ number_format($rate->price * $rate->serviceType->multiplier, 2) }}
                            </p>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                @php
                                    $days = $rate->transit_days;
                                    $bgColor = $days <= 3 ? 'bg-green-100 text-green-800' : 
                                              ($days <= 7 ? 'bg-blue-100 text-blue-800' : 
                                              'bg-yellow-100 text-yellow-800');
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $bgColor }}">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $days }} day{{ $days > 1 ? 's' : '' }}
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.rates.edit', $rate) }}" 
                                   class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-all"
                                   title="Edit">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <form action="{{ route('admin.rates.destroy', $rate) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-all delete-btn"
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this rate?')">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center">
                            <div class="max-w-md mx-auto">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-dollar-sign text-3xl text-gray-400"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Rates Found</h3>
                                <p class="text-gray-600 mb-6">Configure shipping rates to enable rate calculations.</p>
                                <a href="{{ route('admin.rates.create') }}" 
                                   class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 shadow-md hover:shadow-lg">
                                    <i class="fas fa-plus mr-2"></i> Add First Rate
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($rates->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ $rates->firstItem() }} to {{ $rates->lastItem() }} of {{ $rates->total() }} rates
                </div>
                <div class="flex space-x-2">
                    {{ $rates->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Price Analysis -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-soft p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Price Range by Service Type</h3>
            <div class="space-y-4">
                @php
                    $serviceStats = \App\Models\ServiceType::with('weightRates')->get();
                @endphp
                @foreach($serviceStats as $service)
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="font-medium text-gray-800">{{ $service->name }}</span>
                        <span class="text-gray-600">{{ $service->multiplier }}x</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php
                            $maxPrice = $service->weightRates->max('price') ?? 0;
                            $minPrice = $service->weightRates->min('price') ?? 0;
                            $range = $maxPrice - $minPrice;
                            $avgPrice = $service->weightRates->avg('price') ?? 0;
                            $percentage = $maxPrice > 0 ? (($avgPrice - $minPrice) / $range) * 100 : 0;
                        @endphp
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                    <div class="flex justify-between text-sm text-gray-500 mt-1">
                        <span>${{ number_format($minPrice, 2) }}</span>
                        <span>Avg: ${{ number_format($avgPrice, 2) }}</span>
                        <span>${{ number_format($maxPrice, 2) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-soft p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-4">
                <a href="{{ route('admin.rates.create') }}" 
                   class="flex items-center p-4 bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-lg hover:from-indigo-100 hover:to-indigo-200 transition-all">
                    <div class="w-12 h-12 rounded-lg bg-indigo-200 flex items-center justify-center mr-4">
                        <i class="fas fa-plus text-indigo-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Add New Rate</p>
                        <p class="text-sm text-gray-600">Create a new shipping rate</p>
                    </div>
                </a>
                <a href="{{ route('admin.vendors.index') }}" 
                   class="flex items-center p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg hover:from-green-100 hover:to-green-200 transition-all">
                    <div class="w-12 h-12 rounded-lg bg-green-200 flex items-center justify-center mr-4">
                        <i class="fas fa-truck text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Manage Vendors</p>
                        <p class="text-sm text-gray-600">Configure shipping carriers</p>
                    </div>
                </a>
                <a href="{{ route('admin.zones.index') }}" 
                   class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg hover:from-blue-100 hover:to-blue-200 transition-all">
                    <div class="w-12 h-12 rounded-lg bg-blue-200 flex items-center justify-center mr-4">
                        <i class="fas fa-globe text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Manage Zones</p>
                        <p class="text-sm text-gray-600">Configure shipping zones</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter functionality
        const vendorFilter = document.getElementById('vendorFilter');
        const serviceTypeFilter = document.getElementById('serviceTypeFilter');
        const weightFilter = document.getElementById('weightFilter');
        const priceFilter = document.getElementById('priceFilter');
        const rateRows = document.querySelectorAll('.rate-row');
        
        function applyFilters() {
            const vendorValue = vendorFilter.value;
            const serviceValue = serviceTypeFilter.value;
            const weightValue = weightFilter.value;
            const priceValue = priceFilter.value;
            
            rateRows.forEach(row => {
                let show = true;
                
                if (vendorValue && row.dataset.vendor !== vendorValue) {
                    show = false;
                }
                
                if (serviceValue && row.dataset.service !== serviceValue) {
                    show = false;
                }
                
                if (weightValue && parseFloat(row.dataset.weight) > parseFloat(weightValue)) {
                    show = false;
                }
                
                if (priceValue && parseFloat(row.dataset.price) > parseFloat(priceValue)) {
                    show = false;
                }
                
                row.style.display = show ? '' : 'none';
            });
        }
        
        // Add event listeners to filters
        if (vendorFilter) vendorFilter.addEventListener('change', applyFilters);
        if (serviceTypeFilter) serviceTypeFilter.addEventListener('change', applyFilters);
        if (weightFilter) weightFilter.addEventListener('input', applyFilters);
        if (priceFilter) priceFilter.addEventListener('input', applyFilters);
        
        // Quick edit on double click
        rateRows.forEach(row => {
            row.addEventListener('dblclick', function() {
                const editLink = this.querySelector('a[title="Edit"]');
                if (editLink) {
                    window.location.href = editLink.href;
                }
            });
        });
        
        // Add hover effect with price highlighting
        rateRows.forEach(row => {
            const price = parseFloat(row.dataset.price);
            row.addEventListener('mouseenter', function() {
                // Highlight cheaper rates with green, expensive with red
                if (price < 50) {
                    this.classList.add('bg-green-50');
                } else if (price > 100) {
                    this.classList.add('bg-red-50');
                } else {
                    this.classList.add('bg-yellow-50');
                }
            });
            
            row.addEventListener('mouseleave', function() {
                this.classList.remove('bg-green-50', 'bg-red-50', 'bg-yellow-50');
            });
        });
    });
</script>
@endpush
@endsection