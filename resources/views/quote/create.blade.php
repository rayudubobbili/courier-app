@extends('layouts.app')

@section('title', 'Get Shipping Quote - SwiftCourier')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Page Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">Get a Shipping Quote</h1>
                <p class="text-gray-600 text-lg">Fill in your shipment details to get instant rates from top carriers</p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">1</div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-800">Enter Details</p>
                            <p class="text-sm text-gray-600">Current Step</p>
                        </div>
                    </div>
                    
                    <div class="h-1 w-16 bg-gray-300"></div>
                    
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold">2</div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-600">Compare Rates</p>
                            <p class="text-sm text-gray-500">Next Step</p>
                        </div>
                    </div>
                    
                    <div class="h-1 w-16 bg-gray-300"></div>
                    
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold">3</div>
                        <div class="ml-4">
                            <p class="font-semibold text-gray-600">Book Shipment</p>
                            <p class="text-sm text-gray-500">Final Step</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quote Form -->
            <div class="bg-white rounded-2xl shadow-soft p-8">
                <form action="{{ route('quote.calculate') }}" method="POST" id="quoteForm">
                    @csrf
                    
                    <div class="space-y-8">
                        <!-- Service Type Section -->
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b">1. Service Type</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium">
                                        <i class="fas fa-globe mr-2"></i>Shipping Type
                                    </label>
                                    <select name="service_type" id="service_type" 
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" required>
                                        <option value="">Select Shipping Type</option>
                                        <option value="domestic">Domestic (Within Country)</option>
                                        <option value="international">International</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium">
                                        <i class="fas fa-box mr-2"></i>Shipment Type
                                    </label>
                                    <select name="service_type_id" 
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" required>
                                        <option value="">Select Shipment Type</option>
                                        @foreach($serviceTypes as $type)
                                            <option value="{{ $type->id }}">
                                                {{ $type->name }}
                                                @if($type->multiplier != 1.00)
                                                    <span class="text-sm text-gray-500">({{ $type->multiplier }}x rate)</span>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Weight Section -->
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b">2. Package Details</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium">
                                        <i class="fas fa-weight-hanging mr-2"></i>Weight (kg)
                                    </label>
                                    <div class="relative">
                                        <input type="number" name="weight" step="0.5" min="0.5" value="1.0"
                                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                            placeholder="0.5" required>
                                        <span class="absolute right-4 top-3 text-gray-500">kg</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-2">Minimum 0.5 kg. Additional weight can be added later.</p>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium">
                                        <i class="fas fa-cube mr-2"></i>Package Type
                                    </label>
                                    <select class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all">
                                        <option>Standard Box</option>
                                        <option>Envelope</option>
                                        <option>Tube</option>
                                        <option>Pallet</option>
                                        <option>Custom</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Destination Section -->
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b">3. Destination Details</h3>
                            <div id="destination_fields">
                                <!-- International Destination -->
                                <div id="country_field" class="hidden">
                                    <label class="block text-gray-700 mb-2 font-medium">
                                        <i class="fas fa-flag mr-2"></i>Destination Country
                                    </label>
                                    <select name="country_id" id="country_id" 
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all">
                                        <option value="">Select Country</option>
                                        @foreach($countries ?? [] as $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!-- Domestic Destination -->
                                <div id="city_field" class="hidden">
                                    <label class="block text-gray-700 mb-2 font-medium">
                                        <i class="fas fa-city mr-2"></i>Destination City
                                    </label>
                                    <input type="text" name="city" 
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                        placeholder="Enter destination city">
                                </div>
                                
                                <!-- Postal Code -->
                                <div class="mt-6">
                                    <label class="block text-gray-700 mb-2 font-medium">
                                        <i class="fas fa-mail-bulk mr-2"></i>Postal/ZIP Code
                                    </label>
                                    <input type="text" name="postal_code" 
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all" 
                                        placeholder="Enter postal code">
                                </div>
                            </div>
                        </div>

                        <!-- Additional Options -->
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b">4. Additional Options</h3>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input type="checkbox" id="insurance" name="insurance" class="h-5 w-5 text-indigo-600 rounded">
                                    <label for="insurance" class="ml-3 text-gray-700">
                                        <span class="font-medium">Add Extra Insurance</span>
                                        <span class="text-sm text-gray-500 block">Additional coverage for valuable items</span>
                                    </label>
                                </div>
                                
                                <div class="flex items-center">
                                    <input type="checkbox" id="express" name="express" class="h-5 w-5 text-indigo-600 rounded">
                                    <label for="express" class="ml-3 text-gray-700">
                                        <span class="font-medium">Express Delivery</span>
                                        <span class="text-sm text-gray-500 block">Priority handling and faster delivery</span>
                                    </label>
                                </div>
                                
                                <div class="flex items-center">
                                    <input type="checkbox" id="signature" name="signature" class="h-5 w-5 text-indigo-600 rounded">
                                    <label for="signature" class="ml-3 text-gray-700">
                                        <span class="font-medium">Signature Required</span>
                                        <span class="text-sm text-gray-500 block">Recipient must sign for delivery</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="pt-6 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row gap-4">
                                <button type="submit" 
                                    class="flex-1 bg-indigo-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg">
                                    <i class="fas fa-calculator mr-2"></i>Calculate Rates
                                </button>
                                <a href="{{ route('home') }}" 
                                    class="flex-1 bg-gray-200 text-gray-800 py-4 rounded-lg text-lg font-semibold hover:bg-gray-300 transition-all text-center">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </a>
                            </div>
                            <p class="text-center text-gray-500 text-sm mt-4">
                                <i class="fas fa-lock mr-1"></i> Your information is secure. No credit card required for quotes.
                            </p>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Help Section -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-indigo-50 p-6 rounded-xl">
                    <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center mb-4">
                        <i class="fas fa-question-circle text-indigo-600 text-xl"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Need Help?</h4>
                    <p class="text-gray-600 text-sm">Our shipping experts are available 24/7 to assist you.</p>
                </div>
                
                <div class="bg-green-50 p-6 rounded-xl">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mb-4">
                        <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Secure Shipping</h4>
                    <p class="text-gray-600 text-sm">All shipments include insurance and tracking.</p>
                </div>
                
                <div class="bg-purple-50 p-6 rounded-xl">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center mb-4">
                        <i class="fas fa-clock text-purple-600 text-xl"></i>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-2">Fast Quotes</h4>
                    <p class="text-gray-600 text-sm">Get instant rates from multiple carriers.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const serviceType = document.getElementById('service_type');
        const countryField = document.getElementById('country_field');
        const cityField = document.getElementById('city_field');
        const quoteForm = document.getElementById('quoteForm');
        
        // Toggle destination fields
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
            }
        });
        
        // Form validation
        quoteForm.addEventListener('submit', function(e) {
            const weight = quoteForm.querySelector('input[name="weight"]');
            if (parseFloat(weight.value) < 0.5) {
                e.preventDefault();
                alert('Weight must be at least 0.5 kg');
                weight.focus();
                return false;
            }
            
            // Validate service type selection
            if (!serviceType.value) {
                e.preventDefault();
                alert('Please select a shipping type');
                serviceType.focus();
                return false;
            }
        });
        
        // Load countries for international shipping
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
                    });
            }
        });
    });
</script>
@endsection