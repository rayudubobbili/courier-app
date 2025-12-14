@extends('layouts.admin')

@section('title', 'Vendor Details')
@section('page-title', $vendor->name)

@section('content')
<div class="space-y-6">
    <!-- Header with Actions -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div class="flex items-center">
            @if($vendor->logo)
                <img src="{{ asset('storage/' . $vendor->logo) }}" 
                     alt="{{ $vendor->name }}" 
                     class="w-16 h-16 rounded-lg object-cover mr-4">
            @else
                <div class="w-16 h-16 rounded-lg bg-gray-100 flex items-center justify-center mr-4">
                    <span class="text-gray-600 font-bold text-2xl">{{ substr($vendor->name, 0, 2) }}</span>
                </div>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $vendor->name }}</h1>
                <div class="flex items-center mt-1">
                    @if($vendor->is_active)
                        <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                        <span class="text-green-700 font-medium">Active</span>
                    @else
                        <div class="w-3 h-3 rounded-full bg-red-500 mr-2"></div>
                        <span class="text-red-700 font-medium">Inactive</span>
                    @endif
                    <span class="mx-2 text-gray-400">•</span>
                    <span class="text-gray-600">{{ $vendor->zones->count() }} zones</span>
                </div>
            </div>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('admin.vendors.edit', $vendor) }}" 
               class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-all flex items-center">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            <a href="{{ route('admin.vendors.index') }}" 
               class="bg-gray-200 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-300 transition-all flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </div>

    <!-- Vendor Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Basic Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information Card -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-3 text-indigo-600"></i>
                    Vendor Information
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-500 text-sm">Estimated Delivery Time</p>
                            <p class="font-medium text-gray-800">{{ $vendor->estimated_time ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Contact Email</p>
                            <p class="font-medium text-gray-800">{{ $vendor->contact_email ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Support Phone</p>
                            <p class="font-medium text-gray-800">{{ $vendor->support_phone ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Created Date</p>
                            <p class="font-medium text-gray-800">{{ $vendor->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    
                    @if($vendor->description)
                    <div>
                        <p class="text-gray-500 text-sm">Description</p>
                        <p class="text-gray-700 mt-1">{{ $vendor->description }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Zones Card -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center">
                        <i class="fas fa-globe mr-3 text-green-600"></i>
                        Shipping Zones ({{ $vendor->zones->count() }})
                    </h3>
                    <a href="{{ route('admin.zones.create') }}" 
                       class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center">
                        <i class="fas fa-plus mr-1"></i> Add Zone
                    </a>
                </div>
                
                @if($vendor->zones->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Zone Name</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Zone Number</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Base Price</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Countries</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($vendor->zones as $zone)
                            <tr class="hover:bg-gray-50">
                                <td class="py-4 px-4">
                                    <p class="font-medium text-gray-800">{{ $zone->name }}</p>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="text-gray-700">{{ $zone->zone_number ?? 'N/A' }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-gray-800">${{ number_format($zone->base_price, 2) }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($zone->countries->take(3) as $country)
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded">
                                                {{ $country->code }}
                                            </span>
                                        @endforeach
                                        @if($zone->countries->count() > 3)
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded">
                                                +{{ $zone->countries->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.zones.edit', $zone) }}" 
                                           class="text-blue-600 hover:text-blue-800"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#" 
                                           class="text-green-600 hover:text-green-800"
                                           title="View Rates">
                                            <i class="fas fa-dollar-sign"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-globe text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-gray-600 mb-4">No zones configured for this vendor</p>
                    <a href="{{ route('admin.zones.create') }}" 
                       class="inline-flex items-center bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i> Create First Zone
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Stats & Actions -->
        <div class="space-y-6">
            <!-- Stats Card -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Vendor Stats</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Bookings</span>
                        <span class="font-bold text-gray-800">{{ $vendor->bookings->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Active Rates</span>
                        <span class="font-bold text-gray-800">{{ $vendor->weightRates->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Revenue</span>
                        <span class="font-bold text-green-600">${{ number_format($vendor->bookings->sum('total_amount'), 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Avg. Delivery Time</span>
                        <span class="font-bold text-gray-800">{{ $vendor->estimated_time ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-soft p-6 text-white">
                <h3 class="text-lg font-bold mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.zones.create') }}?vendor={{ $vendor->id }}" 
                       class="flex items-center bg-white/20 hover:bg-white/30 p-3 rounded-lg transition-all">
                        <i class="fas fa-plus-circle mr-3"></i>
                        <span>Add New Zone</span>
                    </a>
                    <a href="{{ route('admin.rates.create') }}?vendor={{ $vendor->id }}" 
                       class="flex items-center bg-white/20 hover:bg-white/30 p-3 rounded-lg transition-all">
                        <i class="fas fa-dollar-sign mr-3"></i>
                        <span>Add Shipping Rate</span>
                    </a>
                    <a href="{{ route('admin.vendors.edit', $vendor) }}" 
                       class="flex items-center bg-white/20 hover:bg-white/30 p-3 rounded-lg transition-all">
                        <i class="fas fa-edit mr-3"></i>
                        <span>Edit Vendor</span>
                    </a>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Bookings</h3>
                @if($vendor->bookings->count() > 0)
                <div class="space-y-3">
                    @foreach($vendor->bookings->sortByDesc('created_at')->take(3) as $booking)
                    <div class="border-l-4 border-indigo-500 pl-4 py-2">
                        <p class="font-medium text-gray-800">{{ $booking->booking_number }}</p>
                        <p class="text-sm text-gray-600">{{ $booking->customer_name }}</p>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-xs text-gray-500">{{ $booking->created_at->format('M d') }}</span>
                            <span class="font-bold text-gray-800">${{ number_format($booking->total_amount, 2) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-4">No bookings yet</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection