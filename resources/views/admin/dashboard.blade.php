@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Vendors -->
        <div class="bg-white p-6 rounded-xl shadow-soft border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Vendors</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Vendor::count() }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-500 text-sm font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 12%
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-14 h-14 rounded-lg bg-indigo-100 flex items-center justify-center">
                    <i class="fas fa-truck text-indigo-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Quotes -->
        <div class="bg-white p-6 rounded-xl shadow-soft border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Quotes</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Quote::count() }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-500 text-sm font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 24%
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-14 h-14 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-calculator text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="bg-white p-6 rounded-xl shadow-soft border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Bookings</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Booking::count() }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-500 text-sm font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 18%
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-14 h-14 rounded-lg bg-green-100 flex items-center justify-center">
                    <i class="fas fa-shipping-fast text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Revenue -->
        <div class="bg-white p-6 rounded-xl shadow-soft border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        ${{ number_format(\App\Models\Booking::sum('total_amount'), 2) }}
                    </p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-500 text-sm font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 32%
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-14 h-14 rounded-lg bg-purple-100 flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Stats Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-soft p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Recent Quotes & Bookings</h3>
                    <a href="{{ route('quote.create') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Type</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Number</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Customer</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Amount</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Status</th>
                                <th class="py-3 px-4 text-left text-gray-700 font-semibold">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php
                                $recentActivities = \App\Models\Quote::with('booking')
                                    ->latest()
                                    ->take(6)
                                    ->get();
                            @endphp
                            
                            @forelse($recentActivities as $activity)
                            <tr class="hover:bg-gray-50">
                                <td class="py-4 px-4">
                                    @if($activity->booking)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-shipping-fast mr-1"></i> Booking
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-calculator mr-1"></i> Quote
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($activity->booking)
                                        <span class="font-medium text-gray-800">{{ $activity->booking->booking_number }}</span>
                                    @else
                                        <span class="font-medium text-gray-800">{{ $activity->quote_number }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($activity->booking)
                                        <span class="text-gray-700">{{ Str::limit($activity->booking->customer_name, 15) }}</span>
                                    @else
                                        <span class="text-gray-500">No booking yet</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($activity->booking)
                                        <span class="font-bold text-gray-800">${{ number_format($activity->booking->total_amount, 2) }}</span>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($activity->booking)
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'confirmed' => 'bg-blue-100 text-blue-800',
                                                'picked_up' => 'bg-purple-100 text-purple-800',
                                                'in_transit' => 'bg-indigo-100 text-indigo-800',
                                                'delivered' => 'bg-green-100 text-green-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                            ];
                                            $color = $statusColors[$activity->booking->status] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $color }}">
                                            {{ ucfirst($activity->booking->status) }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ ucfirst($activity->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    <span class="text-gray-600 text-sm">{{ $activity->created_at->format('M d, Y') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-3"></i>
                                    <p>No recent activity</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="space-y-6">
            <!-- Service Types -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Service Types</h3>
                <div class="space-y-4">
                    @foreach(\App\Models\ServiceType::where('is_active', true)->take(5)->get() as $service)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center mr-3">
                                <i class="fas fa-box text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $service->name }}</p>
                                <p class="text-xs text-gray-500">{{ $service->multiplier }}x multiplier</p>
                            </div>
                        </div>
                        <span class="text-gray-600 font-medium">{{ $service->weightRates()->count() }} rates</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Vendors -->
            <div class="bg-white rounded-xl shadow-soft p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Top Vendors</h3>
                <div class="space-y-4">
                    @php
                        $topVendors = \App\Models\Vendor::withCount(['bookings', 'zones'])
                            ->orderBy('bookings_count', 'desc')
                            ->take(3)
                            ->get();
                    @endphp
                    
                    @foreach($topVendors as $vendor)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            @if($vendor->logo)
                                <img src="{{ asset('storage/' . $vendor->logo) }}" 
                                     alt="{{ $vendor->name }}" 
                                     class="w-10 h-10 rounded-lg object-cover mr-3">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center mr-3">
                                    <span class="text-gray-600 font-bold">{{ substr($vendor->name, 0, 2) }}</span>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-800">{{ $vendor->name }}</p>
                                <p class="text-xs text-gray-500">{{ $vendor->bookings_count }} bookings</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800">{{ $vendor->zones_count }} zones</p>
                            <p class="text-xs text-gray-500">{{ $vendor->estimated_time }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-soft p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold">Manage Vendors</h3>
                <i class="fas fa-truck text-2xl opacity-80"></i>
            </div>
            <p class="text-indigo-100 mb-6">Add, edit, or remove shipping carriers</p>
            <a href="{{ route('admin.vendors.index') }}" 
               class="inline-flex items-center bg-white text-indigo-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100">
                Go to Vendors <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-xl shadow-soft p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold">Configure Zones</h3>
                <i class="fas fa-globe text-2xl opacity-80"></i>
            </div>
            <p class="text-green-100 mb-6">Set up shipping zones and countries</p>
            <a href="{{ route('admin.zones.index') }}" 
               class="inline-flex items-center bg-white text-green-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100">
                Go to Zones <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl shadow-soft p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold">Manage Rates</h3>
                <i class="fas fa-dollar-sign text-2xl opacity-80"></i>
            </div>
            <p class="text-blue-100 mb-6">Configure shipping rates and prices</p>
            <a href="{{ route('admin.rates.index') }}" 
               class="inline-flex items-center bg-white text-blue-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100">
                Go to Rates <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- System Status -->
    <div class="bg-white rounded-xl shadow-soft p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6">System Status</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-database text-green-600 text-2xl"></i>
                </div>
                <p class="text-gray-600">Database</p>
                <p class="text-lg font-bold text-green-600">Connected</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-server text-blue-600 text-2xl"></i>
                </div>
                <p class="text-gray-600">Server</p>
                <p class="text-lg font-bold text-blue-600">Running</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-hdd text-indigo-600 text-2xl"></i>
                </div>
                <p class="text-gray-600">Storage</p>
                <p class="text-lg font-bold text-indigo-600">{{ round(disk_free_space('/') / 1024 / 1024 / 1024, 1) }}GB Free</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-code-branch text-purple-600 text-2xl"></i>
                </div>
                <p class="text-gray-600">Version</p>
                <p class="text-lg font-bold text-purple-600">v1.0.0</p>
            </div>
        </div>
    </div>
</div>
@endsection