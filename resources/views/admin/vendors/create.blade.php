@extends('layouts.admin')

@section('title', isset($vendor) ? 'Edit Vendor' : 'Create Vendor')
@section('page-title', isset($vendor) ? 'Edit Vendor' : 'Create New Vendor')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('admin.vendors.index') }}" 
           class="inline-flex items-center text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left mr-2"></i> Back to Vendors
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft p-8">
        <form action="{{ isset($vendor) ? route('admin.vendors.update', $vendor) : route('admin.vendors.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              id="vendorForm">
            @csrf
            @if(isset($vendor))
                @method('PUT')
            @endif
            
            <div class="space-y-8">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b flex items-center">
                        <i class="fas fa-info-circle mr-3 text-indigo-600"></i>
                        Basic Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Vendor Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $vendor->name ?? '') }}"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                required
                                placeholder="Enter vendor name">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2 font-medium">
                                Estimated Delivery Time
                            </label>
                            <input type="text" name="estimated_time" value="{{ old('estimated_time', $vendor->estimated_time ?? '') }}"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                placeholder="e.g., 2-4 business days">
                            <p class="text-gray-500 text-sm mt-1">This will be displayed to customers</p>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <label class="block text-gray-700 mb-2 font-medium">Description</label>
                        <textarea name="description" rows="3"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                            placeholder="Describe the vendor's services and specialties...">{{ old('description', $vendor->description ?? '') }}</textarea>
                        <p class="text-gray-500 text-sm mt-1">Optional. Max 500 characters.</p>
                    </div>
                </div>

                <!-- Logo Upload -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b flex items-center">
                        <i class="fas fa-image mr-3 text-indigo-600"></i>
                        Vendor Logo
                    </h3>
                    
                    @if(isset($vendor) && $vendor->logo)
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-700 font-medium mb-3">Current Logo:</p>
                        <div class="flex items-center space-x-4">
                            <div class="w-24 h-24 rounded-lg overflow-hidden bg-white border border-gray-200">
                                <img src="{{ asset('storage/' . $vendor->logo) }}" 
                                     alt="{{ $vendor->name }}" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div>
                                <a href="{{ asset('storage/' . $vendor->logo) }}" 
                                   target="_blank"
                                   class="inline-flex items-center text-indigo-600 hover:text-indigo-800 text-sm">
                                    <i class="fas fa-external-link-alt mr-2"></i> View Full Size
                                </a>
                                <p class="text-gray-500 text-sm mt-2">Upload new logo to replace</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div>
                        <label class="block text-gray-700 mb-2 font-medium">
                            {{ isset($vendor) && $vendor->logo ? 'Upload New Logo' : 'Upload Logo' }}
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="logo" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                        <span>Upload a file</span>
                                        <input id="logo" name="logo" type="file" class="sr-only" accept="image/*">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">
                                    PNG, JPG, GIF up to 2MB
                                </p>
                                <p class="text-xs text-gray-500">
                                    Recommended: 300x300 pixels
                                </p>
                            </div>
                        </div>
                        @error('logo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        
                        <!-- Preview -->
                        <div id="logoPreview" class="mt-4 hidden">
                            <p class="text-gray-700 font-medium mb-2">Preview:</p>
                            <div class="w-32 h-32 rounded-lg overflow-hidden border border-gray-200">
                                <img id="previewImage" src="" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status & Settings -->
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-6 pb-3 border-b flex items-center">
                        <i class="fas fa-cog mr-3 text-indigo-600"></i>
                        Settings
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                class="h-5 w-5 text-indigo-600 rounded focus:ring-indigo-500"
                                {{ old('is_active', $vendor->is_active ?? true) ? 'checked' : '' }}>
                            <label for="is_active" class="ml-3">
                                <span class="font-medium text-gray-800">Active Vendor</span>
                                <span class="text-gray-600 block text-sm">Inactive vendors won't appear in rate calculations</span>
                            </label>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Contact Email</label>
                                <input type="email" name="contact_email" value="{{ old('contact_email', $vendor->contact_email ?? '') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    placeholder="vendor@example.com">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2 font-medium">Support Phone</label>
                                <input type="text" name="support_phone" value="{{ old('support_phone', $vendor->support_phone ?? '') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition-all"
                                    placeholder="+1 (555) 123-4567">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="pt-6 border-t">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" 
                            class="flex-1 bg-indigo-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i>
                            {{ isset($vendor) ? 'Update Vendor' : 'Create Vendor' }}
                        </button>
                        <a href="{{ route('admin.vendors.index') }}" 
                           class="flex-1 bg-gray-200 text-gray-800 py-4 rounded-lg text-lg font-semibold hover:bg-gray-300 transition-all text-center flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Logo preview
        const logoInput = document.getElementById('logo');
        const previewContainer = document.getElementById('logoPreview');
        const previewImage = document.getElementById('previewImage');
        
        if (logoInput) {
            logoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        previewContainer.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Form validation
        const form = document.getElementById('vendorForm');
        form.addEventListener('submit', function(e) {
            const nameInput = form.querySelector('input[name="name"]');
            if (!nameInput.value.trim()) {
                e.preventDefault();
                alert('Vendor name is required');
                nameInput.focus();
                return false;
            }
            
            const fileInput = form.querySelector('input[name="logo"]');
            if (fileInput && fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                if (!validTypes.includes(file.type)) {
                    e.preventDefault();
                    alert('Please upload a valid image file (JPEG, PNG, GIF)');
                    return false;
                }
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    alert('Image size should be less than 2MB');
                    return false;
                }
            }
        });
    });
</script>
@endpush
@endsection