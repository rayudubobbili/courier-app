<!-- Quick Stats Widget -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-indigo-100">Today's Quotes</p>
                <p class="text-3xl font-bold mt-2">{{ \App\Models\Quote::whereDate('created_at', today())->count() }}</p>
            </div>
            <i class="fas fa-calculator text-2xl opacity-80"></i>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>12% from yesterday</span>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100">Today's Bookings</p>
                <p class="text-3xl font-bold mt-2">{{ \App\Models\Booking::whereDate('created_at', today())->count() }}</p>
            </div>
            <i class="fas fa-shipping-fast text-2xl opacity-80"></i>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>8% from yesterday</span>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100">Today's Revenue</p>
                <p class="text-3xl font-bold mt-2">
                    ${{ number_format(\App\Models\Booking::whereDate('created_at', today())->sum('total_amount'), 2) }}
                </p>
            </div>
            <i class="fas fa-dollar-sign text-2xl opacity-80"></i>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>15% from yesterday</span>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100">Pending Actions</p>
                <p class="text-3xl font-bold mt-2">{{ \App\Models\Quote::where('status', 'pending')->count() }}</p>
            </div>
            <i class="fas fa-clock text-2xl opacity-80"></i>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm">
                <i class="fas fa-exclamation-circle mr-1"></i>
                <span>Requires attention</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Widget -->
<div class="bg-white rounded-xl shadow-soft p-6 mb-8">
    <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Activity</h3>
    <div class="space-y-4">
        @php
            $activities = \App\Models\Quote::with(['booking', 'vendor'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        @endphp
        
        @foreach($activities as $activity)
        <div class="flex items-start">
            <div class="flex-shrink-0">
                @if($activity->booking)
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                        <i class="fas fa-shipping-fast text-green-600"></i>
                    </div>
                @else
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-calculator text-blue-600"></i>
                    </div>
                @endif
            </div>
            <div class="ml-4">
                <div class="flex justify-between">
                    <p class="font-medium text-gray-800">
                        @if($activity->booking)
                            Booking #{{ $activity->booking->booking_number }}
                        @else
                            Quote #{{ $activity->quote_number }}
                        @endif
                    </p>
                    <span class="text-sm text-gray-500">{{ $activity->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-gray-600 text-sm">
                    @if($activity->booking)
                        {{ $activity->booking->customer_name }} • ${{ number_format($activity->booking->total_amount, 2) }}
                    @else
                        {{ ucfirst($activity->service_type) }} • {{ $activity->weight }}kg
                    @endif
                </p>
            </div>
        </div>
        @endforeach
    </div>
</div>