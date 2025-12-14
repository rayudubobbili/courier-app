@extends('layouts.app')

@section('title', 'Shipping Rates - SwiftCourier')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Available Shipping Rates</h1>
                    <p class="text-gray-600">Compare prices and delivery times from our trusted partners</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('quote.create') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                        <i class="fas fa-calculator mr-2"></i>New Calculation
                    </a>
                </div>
            </div>

            <!-- Quote Summary -->
            <div class="bg-white rounded-2xl shadow-soft p-6 mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-2">Quote Summary</h2>
                        <p class="text-gray-600">Quote #: <span class="font-semibold">{{ $quote->quote_number }}</span></p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                            <i class="fas fa-clock mr-2"></i>Valid until {{ now()->addHours(24)->format('M d, Y h:i A') }}
                        </span>
                    </div>
                </div>
                
                <!-- Shipment Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Service Type</p>
                        <p class="font-semibold capitalize">{{ $quote->service_type }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Weight</p>
                        <p class="font-semibold">{{ $quote->weight }} kg</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Shipment Type</p>
                        <p class="font-semibold">{{ $quote->quote_data['service_type_name'] ?? 'Standard' }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Date</p>
                        <p class="font-semibold">{{ $quote->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                
                <!-- Destination Details -->
                @if($quote->service_type === 'international' && $quote->country)
                    <div class="mt-6 p-4 bg-indigo-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Destination</p>
                        <p class="font-semibold text-indigo-700">
                            <i class="fas fa-map-marker-alt mr-2"></i>{{ $quote->country->name }}
                        </p>
                    </div>
                @elseif($quote->service_type === 'domestic' && isset($quote->quote_data['city']))
                    <div class="mt-6 p-4 bg-indigo-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Destination</p>
                        <p class="font-semibold text-indigo-700">
                            <i class="fas fa-city mr-2"></i>{{ $quote->quote_data['city'] }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Rates Comparison -->
            <div class="bg-white rounded-2xl shadow-soft overflow-hidden mb-8">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Available Shipping Options</h2>
                            <p class="text-gray-600">Sorted by price (lowest first)</p>
                        </div>
                        <div class="mt-2 md:mt-0">
                            <span class="text-sm text-gray-500">
                                Showing {{ count($rates) }} option{{ count($rates) !== 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Rates Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="py-4 px-6 text-left text-gray-700 font-semibold">Carrier</th>
                                <th class="py-4 px-6 text-left text-gray-700 font-semibold">Delivery Estimate</th>
                                <th class="py-4 px-6 text-left text-gray-700 font-semibold">Transit Time</th>
                                <th class="py-4 px-6 text-left text-gray-700 font-semibold">Rate</th>
                                <th class="py-4 px-6 text-left text-gray-700 font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($rates as $rate)
                            <tr class="hover:bg-gray-50 transition-all">
                                <td class="py-6 px-6">
                                    <div class="flex items-center">
                                        @if($rate['vendor']['logo'])
                                            <img src="{{ asset('storage/' . $rate['vendor']['logo']) }}" 
                                                 alt="{{ $rate['vendor']['name'] }}" 
                                                 class="w-12 h-12 rounded-lg object-cover mr-4">
                                        @else
                                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                                                <span class="text-indigo-600 font-bold text-lg">
                                                    {{ substr($rate['vendor']['name'], 0, 2) }}
                                                </span>
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-gray-800">{{ $rate['vendor']['name'] }}</h3>
                                            <p class="text-sm text-gray-600">{{ $rate['vendor']['estimated_time'] }}</p>
                                            @if($rate['vendor']['description'])
                                                <p class="text-xs text-gray-500 mt-1">{{ Str::limit($rate['vendor']['description'], 50) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-6 px-6">
                                    @php
                                        $deliveryDate = now()->addDays($rate['transit_days']);
                                    @endphp
                                    <p class="font-medium text-gray-800">{{ $deliveryDate->format('M d, Y') }}</p>
                                    <p class="text-sm text-gray-600">{{ $deliveryDate->diffForHumans() }}</p>
                                </td>
                                <td class="py-6 px-6">
                                    @php
                                        $days = $rate['transit_days'];
                                        $bgColor = $days <= 3 ? 'bg-green-100 text-green-800' : 
                                                  ($days <= 7 ? 'bg-blue-100 text-blue-800' : 
                                                  'bg-yellow-100 text-yellow-800');
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $bgColor }}">
                                        <i class="fas fa-shipping-fast mr-1"></i>
                                        {{ $days }} day{{ $days > 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td class="py-6 px-6">
                                    <p class="text-2xl font-bold text-indigo-600">${{ number_format($rate['final_price'], 2) }}</p>
                                    <p class="text-sm text-gray-600">All inclusive</p>
                                    @if(isset($rate['weight_rate']['service_type']['multiplier']) && $rate['weight_rate']['service_type']['multiplier'] != 1.00)
                                        <p class="text-xs text-gray-500">
                                            {{ $rate['weight_rate']['service_type']['name'] }} rate applied
                                        </p>
                                    @endif
                                </td>
                                <td class="py-6 px-6">
                                    <a href="{{ route('booking.create', ['quote' => $quote->id, 'vendor' => $rate['vendor']['id']]) }}" 
                                       class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition-all shadow-sm hover:shadow-md">
                                        <i class="fas fa-shipping-fast mr-2"></i> Book Now
                                    </a>
                                    <p class="text-xs text-gray-500 mt-2">Free pickup included</p>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-12 px-6 text-center">
                                    <div class="max-w-md mx-auto">
                                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="fas fa-shipping-fast text-3xl text-gray-400"></i>
                                        </div>
                                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Rates Available</h3>
                                        <p class="text-gray-600 mb-6">We couldn't find shipping options matching your criteria. Please try different parameters.</p>
                                        <a href="{{ route('quote.create') }}" 
                                           class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                                            <i class="fas fa-redo mr-2"></i> Try Different Options
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if(count($rates) > 0)
                <!-- Additional Information -->
                <div class="px-6 py-4 border-t bg-gray-50">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div class="text-sm text-gray-600">
                            <p><i class="fas fa-info-circle mr-2"></i> All rates include basic insurance and tracking</p>
                        </div>
                        <div class="mt-2 md:mt-0">
                            <p class="text-sm text-gray-500">Need help choosing? <a href="{{ route('contact') }}" class="text-indigo-600 hover:underline">Contact our experts</a></p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Help Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-2xl shadow-soft">
                    <div class="flex items-start">
                        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center mr-4">
                            <i class="fas fa-shield-alt text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Price Match Guarantee</h3>
                            <p class="text-gray-600">Found a lower rate? Contact us and we'll match it. Your satisfaction is guaranteed.</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-6 rounded-2xl shadow-soft">
                    <div class="flex items-start">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center mr-4">
                            <i class="fas fa-headset text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Need Assistance?</h3>
                            <p class="text-gray-600">Our shipping experts can help you choose the best option for your needs.</p>
                            <a href="{{ route('contact') }}" class="inline-flex items-center text-indigo-600 font-medium mt-2">
                                Contact Support <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection