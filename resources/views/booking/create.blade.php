@extends('layouts.app')

@section('title', 'Book Shipment - SwiftCourier')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Progress Steps -->
            <div class="mb-12">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">1</div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-800">Get Quote</p>
                            <p class="text-sm text-gray-600">Completed</p>
                        </div>
                    </div>
                    
                    <div class="h-1 w-16 bg-indigo-600"></div>
                    
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">2</div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-800">Choose Vendor</p>
                            <p class="text-sm text-gray-600">Completed</p>
                        </div>
                    </div>
                    
                    <div class="h-1 w-16 bg-indigo-600"></div>
                    
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">3</div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-800">Book Shipment</p>
                            <p class="text-sm text-gray-600">Current Step</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Booking Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-soft p-6 md:p-8 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Shipment Details</h2>
                        
                        <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                            @csrf
                            <input type="hidden" name="quote_id" value="{{ $quote->id }}">
                            <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                            
                            <!-- Customer Information -->
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold mb-4 text-gray-700 pb-2 border-b">Customer Information</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Full Name *</label>
                                        <input type="text" name="customer_name" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                            required>
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Email Address *</label>
                                        <input type="email" name="customer_email" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                            required>
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Phone Number *</label>
                                        <input type="tel" name="customer_phone" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                            required>
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Company (Optional)</label>
                                        <input type="text" name="company" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Address Information -->
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold mb-4 text-gray-700 pb-2 border-b">Address Information</h3>
                                <div class="space-y-6">
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Pickup Address *</label>
                                        <textarea name="pickup_address" rows="3" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                            required></textarea>
                                        <p class="text-sm text-gray-500 mt-1">Enter complete address including street, city, and postal code</p>
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Delivery Address *</label>
                                        <textarea name="delivery_address" rows="3" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                            required></textarea>
                                        <p class="text-sm text-gray-500 mt-1">Enter complete address including street, city, and postal code</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pickup Time -->
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold mb-4 text-gray-700 pb-2 border-b">Pickup Preferences</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Preferred Pickup Date</label>
                                        <input type="date" name="pickup_date" min="{{ date('Y-m-d') }}" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                            required>
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 mb-2 font-medium">Preferred Time Window</label>
                                        <select name="pickup_time" 
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all">
                                            <option value="9am-12pm">Morning (9 AM - 12 PM)</option>
                                            <option value="12pm-3pm">Afternoon (12 PM - 3 PM)</option>
                                            <option value="3pm-6pm">Evening (3 PM - 6 PM)</option>
                                            <option value="anytime">Anytime</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Special Instructions -->
                            <div class="mb-8">
                                <label class="block text-gray-700 mb-2 font-medium">Special Instructions (Optional)</label>
                                <textarea name="instructions" rows="3" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                    placeholder="Fragile items, access instructions, delivery timing preferences, etc."></textarea>
                            </div>
                            
                            <!-- Terms & Conditions -->
                            <div class="mb-8">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex items-start">
                                        <input type="checkbox" id="terms" name="terms" class="mt-1 mr-3" required>
                                        <label for="terms" class="text-gray-700">
                                            <span class="font-medium">I agree to the Terms & Conditions</span>
                                            <p class="text-sm text-gray-600 mt-1">
                                                I understand that insurance is included in the shipping cost, and I authorize SwiftCourier to share my shipment details with the selected carrier for delivery purposes.
                                            </p>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" 
                                class="w-full bg-indigo-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg">
                                Confirm & Book Shipment
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Order Summary Sidebar -->
                <div>
                    <div class="bg-white rounded-2xl shadow-soft p-6 sticky top-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b">Order Summary</h3>
                        
                        <!-- Selected Vendor -->
                        <div class="flex items-center mb-6 p-4 bg-indigo-50 rounded-lg">
                            @if($vendor->logo)
                                <img src="{{ asset('storage/' . $vendor->logo) }}" 
                                     alt="{{ $vendor->name }}" 
                                     class="w-12 h-12 rounded-lg object-cover mr-4">
                            @else
                                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                                    <span class="text-indigo-600 font-bold text-lg">
                                        {{ substr($vendor->name, 0, 2) }}
                                    </span>
                                </div>
                            @endif
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $vendor->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $vendor->estimated_time }}</p>
                                @if($vendor->description)
                                    <p class="text-xs text-gray-500 mt-1">{{ Str::limit($vendor->description, 40) }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Price Breakdown -->
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Base Rate</span>
                                <span class="font-medium">${{ number_format($selectedRate['weight_rate']['price'], 2) }}</span>
                            </div>
                            @if(isset($selectedRate['weight_rate']['service_type']['multiplier']) && $selectedRate['weight_rate']['service_type']['multiplier'] != 1.00)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ $selectedRate['weight_rate']['service_type']['name'] }} Multiplier</span>
                                    <span class="font-medium">{{ $selectedRate['weight_rate']['service_type']['multiplier'] }}x</span>
                                </div>
                            @endif
                            <div class="flex justify-between border-t pt-4">
                                <span class="text-lg font-bold text-gray-800">Total Amount</span>
                                <span class="text-2xl font-bold text-indigo-600">${{ number_format($selectedRate['final_price'], 2) }}</span>
                            </div>
                        </div>
                        
                        <!-- Included Services -->
                        <div class="border-t pt-6 mb-6">
                            <h4 class="font-bold text-gray-800 mb-4">Included Services</h4>
                            <ul class="space-y-3">
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-3"></i>
                                    <span class="text-gray-600">Real-time Tracking</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-3"></i>
                                    <span class="text-gray-600">Basic Insurance ($100)</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-3"></i>
                                    <span class="text-gray-600">Customer Support</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-3"></i>
                                    <span class="text-gray-600">Delivery Notification</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check text-green-500 mr-3"></i>
                                    <span class="text-gray-600">Free Pickup</span>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- Shipment Details -->
                        <div class="border-t pt-6">
                            <h4 class="font-bold text-gray-800 mb-4">Shipment Details</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Weight:</span>
                                    <span class="font-medium">{{ $quote->weight }} kg</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Transit Time:</span>
                                    <span class="font-medium">{{ $selectedRate['transit_days'] }} days</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Service Type:</span>
                                    <span class="font-medium">{{ $selectedRate['weight_rate']['service_type']['name'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Estimated Delivery:</span>
                                    @php
                                        $deliveryDate = now()->addDays($selectedRate['transit_days']);
                                    @endphp
                                    <span class="font-medium">{{ $deliveryDate->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Help Card -->
                    <div class="mt-6 bg-blue-50 p-6 rounded-2xl">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                                <i class="fas fa-headset text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-2">Need Help?</h4>
                                <p class="text-gray-600 text-sm">Our support team is available 24/7 to assist with your booking.</p>
                                <a href="{{ route('contact') }}" class="inline-flex items-center text-blue-600 font-medium text-sm mt-2">
                                    Contact Support <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bookingForm = document.getElementById('bookingForm');
        const pickupDate = bookingForm.querySelector('input[name="pickup_date"]');
        
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        pickupDate.min = today;
        
        // Form validation
        bookingForm.addEventListener('submit', function(e) {
            const terms = bookingForm.querySelector('#terms');
            if (!terms.checked) {
                e.preventDefault();
                alert('Please agree to the Terms & Conditions to proceed.');
                terms.focus();
                return false;
            }
            
            // Validate pickup date
            const selectedDate = new Date(pickupDate.value);
            const todayDate = new Date(today);
            if (selectedDate < todayDate) {
                e.preventDefault();
                alert('Pickup date cannot be in the past.');
                pickupDate.focus();
                return false;
            }
        });
    });
</script>
@endsection