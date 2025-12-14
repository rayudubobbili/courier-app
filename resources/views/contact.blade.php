@extends('layouts.app')

@section('title', 'Contact Us - SwiftCourier')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">Contact Us</h1>
                <p class="text-gray-600 text-lg">We're here to help with all your shipping needs</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Contact Information -->
                <div>
                    <div class="bg-white rounded-2xl shadow-soft p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Get in Touch</h2>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-phone text-indigo-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 mb-1">Phone Support</h4>
                                    <p class="text-gray-600">+1 (555) 123-4567</p>
                                    <p class="text-sm text-gray-500">24/7 customer support</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-envelope text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 mb-1">Email Us</h4>
                                    <p class="text-gray-600">support@swiftcourier.com</p>
                                    <p class="text-sm text-gray-500">Response within 2 hours</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mr-4">
                                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 mb-1">Visit Us</h4>
                                    <p class="text-gray-600">123 Shipping Street</p>
                                    <p class="text-gray-600">Logistics City, LC 10001</p>
                                    <p class="text-sm text-gray-500">Mon-Fri, 9AM-6PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Social Media -->
                        <div class="mt-8 pt-8 border-t">
                            <h4 class="font-bold text-gray-800 mb-4">Follow Us</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-indigo-100 hover:text-indigo-600">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-blue-100 hover:text-blue-600">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-pink-100 hover:text-pink-600">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-blue-100 hover:text-blue-700">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-soft p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Send us a Message</h2>
                        
                        <form action="#" method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium">Your Name *</label>
                                    <input type="text" name="name" 
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                        required>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 mb-2 font-medium">Email Address *</label>
                                    <input type="email" name="email" 
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                        required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Phone Number</label>
                                <input type="tel" name="phone" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Subject *</label>
                                <select name="subject" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    required>
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Technical Support</option>
                                    <option value="billing">Billing Question</option>
                                    <option value="quote">Shipping Quote</option>
                                    <option value="tracking">Tracking Issue</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Message *</label>
                                <textarea name="message" rows="5" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    required></textarea>
                            </div>
                            
                            <div class="flex items-start">
                                <input type="checkbox" id="newsletter" name="newsletter" class="mt-1 mr-3">
                                <label for="newsletter" class="text-gray-700">
                                    <span class="font-medium">Subscribe to our newsletter</span>
                                    <span class="text-sm text-gray-500 block">Get shipping tips and exclusive offers</span>
                                </label>
                            </div>
                            
                            <button type="submit" 
                                class="w-full bg-indigo-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="mt-16">
                <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">Frequently Asked Questions</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @php
                        $faqs = [
                            ['question' => 'How do I track my shipment?', 'answer' => 'You can track your shipment using the tracking number provided in your confirmation email. Visit our tracking page and enter the number for real-time updates.'],
                            ['question' => 'What is your delivery time?', 'answer' => 'Delivery times vary based on destination and service type. Domestic shipments typically take 2-5 business days, while international shipments take 5-10 business days.'],
                            ['question' => 'Do you offer insurance?', 'answer' => 'Yes, all shipments include basic insurance coverage. Additional insurance can be purchased for valuable items during the booking process.'],
                            ['question' => 'How are shipping rates calculated?', 'answer' => 'Rates are based on package weight, dimensions, destination, and service type. Our calculator provides instant quotes from multiple carriers.'],
                            ['question' => 'Can I change delivery address?', 'answer' => 'Address changes can be made before the shipment is picked up. Contact our support team immediately if you need to change the delivery address.'],
                            ['question' => 'What payment methods do you accept?', 'answer' => 'We accept all major credit cards, PayPal, and bank transfers for business accounts.'],
                        ];
                    @endphp
                    
                    @foreach($faqs as $faq)
                        <div class="bg-white p-6 rounded-xl shadow-soft">
                            <h4 class="font-bold text-gray-800 mb-2">{{ $faq['question'] }}</h4>
                            <p class="text-gray-600">{{ $faq['answer'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection