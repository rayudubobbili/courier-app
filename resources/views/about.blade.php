@extends('layouts.app')

@section('title', 'About Us - SwiftCourier')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-800 mb-6">About SwiftCourier</h1>
            <p class="text-gray-600 text-lg max-w-3xl mx-auto">Delivering excellence in logistics and shipping solutions since 2024. We connect businesses and individuals across the globe with reliable, efficient, and affordable shipping services.</p>
        </div>

        <!-- Our Story -->
        <div class="max-w-4xl mx-auto mb-16">
            <div class="bg-white rounded-2xl shadow-soft p-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Our Story</h2>
                <div class="space-y-4 text-gray-600">
                    <p>Founded in 2024, SwiftCourier began with a simple mission: to make shipping accessible, transparent, and reliable for everyone. What started as a small local delivery service has grown into a global logistics platform connecting thousands of customers with trusted shipping providers.</p>
                    <p>Our journey has been driven by innovation and customer-centric solutions. We recognized the challenges businesses and individuals face when navigating the complex world of shipping – hidden fees, unreliable delivery times, and poor customer service. SwiftCourier was created to solve these problems.</p>
                    <p>Today, we partner with over 50 leading carriers worldwide, offering comprehensive shipping solutions for packages of all sizes and types. From delicate electronics to bulk commercial shipments, we've built expertise in handling diverse shipping needs.</p>
                </div>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <div class="bg-white rounded-2xl shadow-soft p-8">
                <div class="w-16 h-16 rounded-xl bg-indigo-100 flex items-center justify-center mb-6">
                    <i class="fas fa-bullseye text-indigo-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Mission</h3>
                <p class="text-gray-600">To revolutionize the shipping industry by providing transparent, reliable, and affordable logistics solutions that empower businesses and individuals to connect globally with confidence and ease.</p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-soft p-8">
                <div class="w-16 h-16 rounded-xl bg-green-100 flex items-center justify-center mb-6">
                    <i class="fas fa-eye text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Our Vision</h3>
                <p class="text-gray-600">To become the world's most trusted shipping platform, recognized for innovation, reliability, and exceptional customer service in connecting people and businesses across borders.</p>
            </div>
        </div>

        <!-- Our Values -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Our Values</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Reliability</h3>
                    <p class="text-gray-600">We deliver on our promises, ensuring every shipment reaches its destination safely and on time.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Customer Focus</h3>
                    <p class="text-gray-600">Our customers are at the heart of everything we do. We listen, adapt, and exceed expectations.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-lightbulb text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Innovation</h3>
                    <p class="text-gray-600">We continuously improve our technology and processes to provide cutting-edge shipping solutions.</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Meet Our Leadership</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                    $team = [
                        ['name' => 'Sarah Johnson', 'role' => 'CEO & Founder', 'bio' => '20+ years in logistics industry', 'image' => 'SJ'],
                        ['name' => 'Michael Chen', 'role' => 'CTO', 'bio' => 'Technology innovation expert', 'image' => 'MC'],
                        ['name' => 'Emma Wilson', 'role' => 'Operations Director', 'bio' => 'Supply chain management specialist', 'image' => 'EW'],
                    ];
                @endphp
                
                @foreach($team as $member)
                    <div class="bg-white rounded-2xl shadow-soft p-6 text-center">
                        <div class="w-24 h-24 rounded-full bg-indigo-100 flex items-center justify-center mx-auto mb-4">
                            <span class="text-indigo-600 font-bold text-2xl">{{ $member['image'] }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $member['name'] }}</h3>
                        <p class="text-indigo-600 font-medium mb-2">{{ $member['role'] }}</p>
                        <p class="text-gray-600 text-sm">{{ $member['bio'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Stats -->
        <div class="bg-indigo-600 text-white rounded-2xl p-8 mb-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold mb-2">50+</div>
                    <div class="text-indigo-200">Carrier Partners</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">150+</div>
                    <div class="text-indigo-200">Countries Served</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">10K+</div>
                    <div class="text-indigo-200">Monthly Shipments</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">98%</div>
                    <div class="text-indigo-200">Customer Satisfaction</div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Ready to Ship with Confidence?</h2>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto">Join thousands of satisfied customers who trust SwiftCourier for their shipping needs.</p>
            <a href="{{ route('quote.create') }}" class="inline-flex items-center bg-indigo-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all">
                <i class="fas fa-shipping-fast mr-2"></i> Get Started Now
            </a>
        </div>
    </div>
</div>
@endsection