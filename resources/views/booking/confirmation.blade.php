@extends('layouts.app')

@section('title', 'Booking Confirmation - SwiftCourier')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Success Message -->
            <div class="text-center mb-12">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-check text-green-600 text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-gray-800 mb-4">Booking Confirmed!</h1>
                <p class="text-gray-600 text-lg">Your shipment has been successfully booked. Below are your booking details.</p>
            </div>

            <!-- Booking Summary Card -->
            <div class="bg-white rounded-2xl shadow-soft p-8 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Booking Details</h2>
                        
                        <div class="space-y-6">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Booking Number</p>
                                <p class="text-xl font-bold text-indigo-600">{{ $booking->booking_number }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Status</p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-2"></i> {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Booking Date</p>
                                <p class="font-medium">{{ $booking->created_at->format('F d, Y h:i A') }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Total Amount</p>
                                <p class="text-3xl font-bold text-indigo-600">${{ number_format($booking->total_amount, 2) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Customer Details</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Customer Name</p>
                                <p class="font-medium">{{ $booking->customer_name }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Email Address</p>
                                <p class="font-medium">{{ $booking->customer_email }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Phone Number</p>
                                <p class="font-medium">{{ $booking->customer_phone }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Shipping Vendor</p>
                                <p class="font-medium">{{ $booking->vendor->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tracking Information -->
                <div class="mt-8 pt-8 border-t">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Tracking Information</h3>
                    <div class="bg-gray-50 p-6 rounded-xl">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                            <div>
                                <p class="text-gray-600 mb-2">Your shipment is being processed. Tracking information will be available soon.</p>
                                <p class="text-sm text-gray-500">You will receive tracking updates via email and SMS.</p>
                            </div>
                            <div class="mt-4 md:mt-0">
                                <a href="{{ route('tracking') }}" class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                                    <i class="fas fa-map-marker-alt mr-2"></i> Track Shipment
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-white p-6 rounded-xl shadow-soft">
                    <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center mb-4">
                        <i class="fas fa-envelope text-indigo-600"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Check Your Email</h4>
                    <p class="text-gray-600 text-sm">We've sent a confirmation email with all booking details to {{ $booking->customer_email }}</p>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-soft">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mb-4">
                        <i class="fas fa-truck text-green-600"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Prepare for Pickup</h4>
                    <p class="text-gray-600 text-sm">Ensure your package is ready for pickup at the specified address and time.</p>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-soft">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mb-4">
                        <i class="fas fa-headset text-blue-600"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Need Help?</h4>
                    <p class="text-gray-600 text-sm">Contact our support team for any questions about your shipment.</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('home') }}" class="flex-1 bg-indigo-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all text-center">
                    <i class="fas fa-home mr-2"></i> Return to Home
                </a>
                <a href="{{ route('quote.create') }}" class="flex-1 bg-white text-indigo-600 py-4 rounded-lg text-lg font-semibold hover:bg-gray-50 transition-all border border-indigo-600 text-center">
                    <i class="fas fa-shipping-fast mr-2"></i> New Shipment
                </a>
                <a href="{{ route('tracking') }}" class="flex-1 bg-gray-800 text-white py-4 rounded-lg text-lg font-semibold hover:bg-gray-900 transition-all text-center">
                    <i class="fas fa-map-marker-alt mr-2"></i> Track Shipment
                </a>
            </div>
        </div>
    </div>
</div>
@endsection