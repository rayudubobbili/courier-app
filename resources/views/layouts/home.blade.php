@extends('layouts.app')

@section('title', 'SwiftCourier - Fast & Reliable Shipping')

@section('content')
    <!-- Hero Section -->
    <section class="gradient-bg text-white py-16 md:py-24">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">Fast, Secure & Reliable Courier Services</h1>
            <p class="text-xl mb-10 max-w-3xl mx-auto opacity-90">Ship anything, anywhere with our trusted global network. Real-time tracking, competitive rates, and exceptional customer service.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('quote.create') }}" class="bg-white text-indigo-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl">
                    <i class="fas fa-calculator mr-2"></i>Calculate Shipping Cost
                </a>
                <a href="{{ route('tracking') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:text-indigo-600 transition-all">
                    <i class="fas fa-map-marker-alt mr-2"></i>Track Your Shipment
                </a>
            </div>
        </div>
    </section>

    <!-- Rate Calculator Section -->
    <section class="py-16 bg-white -mt-8">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-3">Instant Rate Calculator</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Get real-time shipping rates from multiple carriers in seconds. Compare prices and delivery times.</p>
                </div>
                
                <div class="bg-gray-50 p-6 md:p-8 rounded-2xl shadow-soft border border-gray-200">
                    <form action="{{ route('quote.calculate') }}" method="POST" id="rateCalculator">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <!-- Service Type -->
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Service Type <span class="text-red-500">*</span></label>
                                <select name="service_type" id="service_type" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all appearance-none" required>
                                    <option value="">Select Type</option>
                                    <option value="domestic">Domestic</option>
                                    <option value="international">International</option>
                                </select>
                            </div>

                            <!-- Weight -->
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Weight (kg) <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="number" name="weight" step="0.5" min="0.5" value="1.0"
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                        placeholder="0.5" required>
                                    <span class="absolute right-4 top-3 text-gray-500">kg</span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Minimum 0.5 kg</p>
                            </div>

                            <!-- Country Field (Hidden by default) -->
                            <div id="country_field" class="hidden">
                                <label class="block text-gray-700 mb-2 font-medium">Destination Country <span class="text-red-500">*</span></label>
                                <select name="country_id" id="country_id" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all appearance-none">
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- City Field (Hidden by default) -->
                            <div id="city_field" class="hidden">
                                <label class="block text-gray-700 mb-2 font-medium">Destination City <span class="text-red-500">*</span></label>
                                <input type="text" name="city" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                    placeholder="Enter city">
                            </div>

                            <!-- Shipment Type -->
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Shipment Type <span class="text-red-500">*</span></label>
                                <select name="service_type_id" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all appearance-none" required>
                                    <option value="">Select Type</option>
                                    @foreach($serviceTypes as $type)
                                        <option value="{{ $type->id }}" data-multiplier="{{ $type->multiplier }}">
                                            {{ $type->name }} 
                                            @if($type->multiplier != 1.00)
                                                <span class="text-sm text-gray-500">({{ $type->multiplier }}x rate)</span>
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="text-center mt-8 pt-6 border-t border-gray-200">
                            <button type="submit" 
                                class="bg-indigo-600 text-white px-12 py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg">
                                <i class="fas fa-calculator mr-2"></i>Calculate Rates
                            </button>
                            <p class="text-gray-500 text-sm mt-4">No credit card required. Get instant quotes from top carriers.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-indigo-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-indigo-600 mb-2">150+</div>
                    <div class="text-gray-700 font-medium">Countries Served</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-indigo-600 mb-2">50K+</div>
                    <div class="text-gray-700 font-medium">Monthly Shipments</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-indigo-600 mb-2">98%</div>
                    <div class="text-gray-700 font-medium">On-Time Delivery</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-indigo-600 mb-2">24/7</div>
                    <div class="text-gray-700 font-medium">Customer Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Services Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-3">Our Services</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Comprehensive shipping solutions tailored to your specific needs</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $services = [
                        ['icon' => 'fa-prescription-bottle', 'title' => 'Medicine Shipment', 'desc' => 'Temperature-controlled transport for pharmaceuticals with real-time monitoring', 'color' => 'green'],
                        ['icon' => 'fa-pallet', 'title' => 'Bulk Shipment', 'desc' => 'Cost-effective solutions for large volume shipments with volume discounts', 'color' => 'blue'],
                        ['icon' => 'fa-radiation', 'title' => 'Dangerous Goods', 'desc' => 'Certified handling of hazardous materials with proper documentation', 'color' => 'red'],
                        ['icon' => 'fa-boxes', 'title' => 'Mix Shipment', 'desc' => 'Combined cargo with optimized routing for maximum efficiency', 'color' => 'purple'],
                        ['icon' => 'fa-shopping-cart', 'title' => 'Commercial Shipment', 'desc' => 'B2B logistics solutions with dedicated account management', 'color' => 'indigo'],
                        ['icon' => 'fa-laptop', 'title' => 'Electronics', 'desc' => 'Secure, anti-static transport for sensitive electronics', 'color' => 'orange'],
                    ];
                @endphp
                
                @foreach($services as $service)
                    <div class="bg-white p-6 rounded-xl shadow-soft border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 rounded-xl bg-{{ $service['color'] }}-100 flex items-center justify-center mb-6">
                            <i class="fas {{ $service['icon'] }} text-2xl text-{{ $service['color'] }}-600"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-gray-800">{{ $service['title'] }}</h3>
                        <p class="text-gray-600 mb-6">{{ $service['desc'] }}</p>
                        <a href="{{ route('quote.create') }}" class="inline-flex items-center text-indigo-600 font-semibold hover:text-indigo-800 transition-all">
                            Get Quote <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How to Navigate Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-3">How to Ship with Us</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Simple 4-step process for hassle-free shipping</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center relative">
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-0.5 bg-indigo-200 hidden lg:block"></div>
                    <div class="relative z-10">
                        <div class="w-20 h-20 rounded-full bg-white border-4 border-indigo-100 flex items-center justify-center mx-auto mb-6 shadow-md">
                            <div class="w-16 h-16 rounded-full bg-indigo-600 text-white flex items-center justify-center">
                                <span class="text-2xl font-bold">1</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Get Quote</h3>
                        <p class="text-gray-600">Use our calculator to get instant rates from multiple carriers</p>
                    </div>
                </div>
                
                <div class="text-center relative">
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-0.5 bg-indigo-200 hidden lg:block"></div>
                    <div class="relative z-10">
                        <div class="w-20 h-20 rounded-full bg-white border-4 border-indigo-100 flex items-center justify-center mx-auto mb-6 shadow-md">
                            <div class="w-16 h-16 rounded-full bg-indigo-600 text-white flex items-center justify-center">
                                <span class="text-2xl font-bold">2</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Choose Vendor</h3>
                        <p class="text-gray-600">Compare rates, transit times, and services from top carriers</p>
                    </div>
                </div>
                
                <div class="text-center relative">
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-0.5 bg-indigo-200 hidden lg:block"></div>
                    <div class="relative z-10">
                        <div class="w-20 h-20 rounded-full bg-white border-4 border-indigo-100 flex items-center justify-center mx-auto mb-6 shadow-md">
                            <div class="w-16 h-16 rounded-full bg-indigo-600 text-white flex items-center justify-center">
                                <span class="text-2xl font-bold">3</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Book & Pay</h3>
                        <p class="text-gray-600">Complete booking with secure payment and schedule pickup</p>
                    </div>
                </div>
                
                <div class="text-center relative">
                    <div class="relative z-10">
                        <div class="w-20 h-20 rounded-full bg-white border-4 border-indigo-100 flex items-center justify-center mx-auto mb-6 shadow-md">
                            <div class="w-16 h-16 rounded-full bg-indigo-600 text-white flex items-center justify-center">
                                <span class="text-2xl font-bold">4</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Track & Deliver</h3>
                        <p class="text-gray-600">Real-time tracking until delivery with notifications</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-3">Why Choose SwiftCourier?</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">We go the extra mile for your shipments</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-soft border border-gray-100 hover:shadow-lg transition-all">
                    <div class="w-16 h-16 rounded-xl bg-green-100 flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-800">100% Secure & Insured</h3>
                    <p class="text-gray-600">All shipments include insurance coverage with secure handling protocols and GPS tracking.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-soft border border-gray-100 hover:shadow-lg transition-all">
                    <div class="w-16 h-16 rounded-xl bg-blue-100 flex items-center justify-center mb-6">
                        <i class="fas fa-clock text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-800">On-Time Delivery Guarantee</h3>
                    <p class="text-gray-600">95% on-time delivery rate with real-time tracking updates and guaranteed delivery windows.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-soft border border-gray-100 hover:shadow-lg transition-all">
                    <div class="w-16 h-16 rounded-xl bg-purple-100 flex items-center justify-center mb-6">
                        <i class="fas fa-headset text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-800">24/7 Customer Support</h3>
                    <p class="text-gray-600">Round-the-clock customer support via phone, email, and chat for all your shipping queries.</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                <div class="bg-white p-8 rounded-xl shadow-soft border border-gray-100 hover:shadow-lg transition-all">
                    <div class="w-16 h-16 rounded-xl bg-orange-100 flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-3xl text-orange-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Competitive Pricing</h3>
                    <p class="text-gray-600">Get the best rates from multiple carriers with our price comparison technology.</p>
                </div>
                
                <div class="bg-white p-8 rounded-xl shadow-soft border border-gray-100 hover:shadow-lg transition-all">
                    <div class="w-16 h-16 rounded-xl bg-red-100 flex items-center justify-center mb-6">
                        <i class="fas fa-globe-americas text-3xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Global Network</h3>
                    <p class="text-gray-600">Access to 150+ countries with local expertise and customs clearance assistance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-3">What Our Clients Say</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Trusted by thousands of businesses worldwide</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $testimonials = [
                        ['name' => 'Sarah Johnson', 'role' => 'E-commerce Business Owner', 'content' => 'SwiftCourier reduced our shipping costs by 30% while improving delivery times. Their customer service is exceptional!', 'rating' => 5, 'image' => 'SJ'],
                        ['name' => 'Michael Chen', 'role' => 'Pharmaceutical Distributor', 'content' => 'Their temperature-controlled shipping for medicines is reliable and professional. Never had an issue in 2 years.', 'rating' => 5, 'image' => 'MC'],
                        ['name' => 'Emma Wilson', 'role' => 'Electronics Retailer', 'content' => 'Secure handling of fragile electronics with real-time tracking. Highly recommended for sensitive shipments!', 'rating' => 5, 'image' => 'EW'],
                    ];
                @endphp
                
                @foreach($testimonials as $testimonial)
                    <div class="bg-white p-8 rounded-xl shadow-soft border border-gray-100 hover:shadow-lg transition-all">
                        <div class="flex items-center mb-6">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-yellow-400 mr-1"></i>
                            @endfor
                        </div>
                        <p class="text-gray-700 italic mb-8 text-lg">"{{ $testimonial['content'] }}"</p>
                        <div class="flex items-center">
                            <div class="w-14 h-14 rounded-full bg-indigo-100 flex items-center justify-center mr-4">
                                <span class="text-indigo-600 font-bold text-xl">{{ $testimonial['image'] }}</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">{{ $testimonial['name'] }}</h4>
                                <p class="text-gray-600">{{ $testimonial['role'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('quote.create') }}" class="inline-flex items-center bg-indigo-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg">
                    Start Shipping Today <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const serviceType = document.getElementById('service_type');
        const countryField = document.getElementById('country_field');
        const cityField = document.getElementById('city_field');
        
        // Toggle country/city fields based on service type
        serviceType.addEventListener('change', function() {
            if (this.value === 'international') {
                countryField.classList.remove('hidden');
                countryField.querySelector('select').setAttribute('required', 'required');
                cityField.classList.add('hidden');
                cityField.querySelector('input').removeAttribute('required');
            } else if (this.value === 'domestic') {
                countryField.classList.add('hidden');
                countryField.querySelector('select').removeAttribute('required');
                cityField.classList.remove('hidden');
                cityField.querySelector('input').setAttribute('required', 'required');
            } else {
                countryField.classList.add('hidden');
                cityField.classList.add('hidden');
                countryField.querySelector('select').removeAttribute('required');
                cityField.querySelector('input').removeAttribute('required');
            }
        });
        
        // Form validation
        const form = document.getElementById('rateCalculator');
        form.addEventListener('submit', function(e) {
            const weight = form.querySelector('input[name="weight"]');
            if (parseFloat(weight.value) < 0.5) {
                e.preventDefault();
                alert('Weight must be at least 0.5 kg');
                weight.focus();
                return false;
            }
        });
        
        // Load countries via AJAX for international shipping
        serviceType.addEventListener('change', function() {
            if (this.value === 'international') {
                fetch('/api/countries/international')
                    .then(response => response.json())
                    .then(data => {
                        const countrySelect = document.getElementById('country_id');
                        countrySelect.innerHTML = '<option value="">Select Country</option>';
                        data.forEach(country => {
                            const option = document.createElement('option');
                            option.value = country.id;
                            option.textContent = country.name;
                            countrySelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error loading countries:', error));
            }
        });
        
        // Initialize based on current selection
        if (serviceType.value === 'international') {
            countryField.classList.remove('hidden');
        } else if (serviceType.value === 'domestic') {
            cityField.classList.remove('hidden');
        }
    });
</script>
@endsection