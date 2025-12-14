@extends('layouts.admin')

@section('title', 'Manage Zones')
@section('page-title', 'Zones Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Shipping Zones</h1>
            <p class="text-gray-600">Configure shipping zones and assign countries</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.zones.create') }}" 
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition-all flex items-center shadow-md hover:shadow-lg">
                <i class="fas fa-plus mr-2"></i> Create New Zone
            </a>
        </div>
    </div>

    <!-- Zones Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center mr-4">
                    <i class="fas fa-globe text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Zones</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Zone::count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mr-4">
                    <i class="fas fa-flag text-green-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Countries</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Country::count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                    <i class="fas fa-truck text-blue-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Vendors</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Vendor::count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-soft p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center mr-4">
                    <i class="fas fa-dollar-sign text-purple-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Avg. Base Price</p>
                    <p class="text-2xl font-bold text-gray-800">
                        ${{ number_format(\App\Models\Zone::avg('base_price') ?? 0, 2) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Zones Table -->
    <div class="bg-white rounded-xl shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Zone Name</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Vendor</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Zone Number</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Base Price</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Countries</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Rates</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($zones as $zone)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-globe text-indigo-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $zone->name }}</h4>
                                    <p class="text-sm text-gray-500">ID: {{ $zone->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                @if($zone->vendor->logo)
                                    <img src="{{ asset('storage/' . $zone->vendor->logo) }}" 
                                         alt="{{ $zone->vendor->name }}" 
                                         class="w-8 h-8 rounded-lg object-cover mr-2">
                                @else
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center mr-2">
                                        <span class="text-gray-600 text-xs font-bold">{{ substr($zone->vendor->name, 0, 2) }}</span>
                                    </div>
                                @endif
                                <span class="text-gray-700">{{ $zone->vendor->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-mono text-gray-800 bg-gray-100 px-2 py-1 rounded text-sm">{{ $zone->zone_number ?? 'N/A' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-800">${{ number_format($zone->base_price, 2) }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex flex-wrap gap-1">
                                @foreach($zone->countries->take(3) as $country)
                                    <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded">
                                        <i class="fas fa-flag mr-1 text-gray-400"></i>
                                        {{ $country->code }}
                                    </span>
                                @endforeach
                                @if($zone->countries->count() > 3)
                                    <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded">
                                        +{{ $zone->countries->count() - 3 }} more
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-1">{{ $zone->countries->count() }} countries</p>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <i class="fas fa-dollar-sign text-gray-400 mr-2"></i>
                                <span class="font-medium text-gray-800">{{ $zone->weightRates()->count() }}</span>
                                <span class="text-gray-500 text-sm ml-1">rates</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.zones.edit', $zone) }}" 
                                   class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-all"
                                   title="Edit">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <a href="#" 
                                   class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center hover:bg-green-200 transition-all"
                                   title="View Details">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <form action="{{ route('admin.zones.destroy', $zone) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-all delete-btn"
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete {{ $zone->name }}?')">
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
                                    <i class="fas fa-globe text-3xl text-gray-400"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Zones Found</h3>
                                <p class="text-gray-600 mb-6">Create your first shipping zone to get started.</p>
                                <a href="{{ route('admin.zones.create') }}" 
                                   class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 shadow-md hover:shadow-lg">
                                    <i class="fas fa-plus mr-2"></i> Create First Zone
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($zones->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ $zones->firstItem() }} to {{ $zones->lastItem() }} of {{ $zones->total() }} zones
                </div>
                <div class="flex space-x-2">
                    {{ $zones->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Map Visualization -->
    <div class="bg-white rounded-xl shadow-soft p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Zones Distribution</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $vendors = \App\Models\Vendor::withCount('zones')->get();
            @endphp
            
            @foreach($vendors as $vendor)
            <div class="border rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center">
                        @if($vendor->logo)
                            <img src="{{ asset('storage/' . $vendor->logo) }}" 
                                 alt="{{ $vendor->name }}" 
                                 class="w-8 h-8 rounded-lg object-cover mr-2">
                        @else
                            <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center mr-2">
                                <span class="text-gray-600 text-xs font-bold">{{ substr($vendor->name, 0, 2) }}</span>
                            </div>
                        @endif
                        <span class="font-medium text-gray-800">{{ $vendor->name }}</span>
                    </div>
                    <span class="font-bold text-indigo-600">{{ $vendor->zones_count }} zones</span>
                </div>
                <div class="space-y-2">
                    @foreach($vendor->zones as $zone)
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">{{ $zone->name }}</span>
                        <span class="font-medium">${{ number_format($zone->base_price, 2) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Interactive features for zones
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effects to zone rows
        const zoneRows = document.querySelectorAll('tbody tr');
        zoneRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.classList.add('bg-indigo-50');
            });
            row.addEventListener('mouseleave', function() {
                this.classList.remove('bg-indigo-50');
            });
        });
        
        // Quick edit on double click
        zoneRows.forEach(row => {
            row.addEventListener('dblclick', function() {
                const editLink = this.querySelector('a[title="Edit"]');
                if (editLink) {
                    window.location.href = editLink.href;
                }
            });
        });
    });
</script>
@endpush
@endsection