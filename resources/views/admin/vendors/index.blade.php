@extends('layouts.admin')

@section('title', 'Manage Vendors')
@section('page-title', 'Vendors Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Shipping Vendors</h1>
            <p class="text-gray-600">Manage shipping carriers and service providers</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.vendors.create') }}" 
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition-all flex items-center shadow-md hover:shadow-lg">
                <i class="fas fa-plus mr-2"></i> Add New Vendor
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-xl shadow-soft p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-700 mb-2">Search Vendors</label>
                <input type="text" placeholder="Search by name..." 
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Status</label>
                <select class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Sort By</label>
                <select class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="name_asc">Name A-Z</option>
                    <option value="name_desc">Name Z-A</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Vendors Table -->
    <div class="bg-white rounded-xl shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Vendor</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Description</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Estimated Time</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Zones</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Status</th>
                        <th class="py-4 px-6 text-left text-gray-700 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($vendors as $vendor)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                @if($vendor->logo)
                                    <img src="{{ asset('storage/' . $vendor->logo) }}" 
                                         alt="{{ $vendor->name }}" 
                                         class="w-12 h-12 rounded-lg object-cover mr-4">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center mr-4">
                                        <span class="text-gray-600 font-bold text-lg">{{ substr($vendor->name, 0, 2) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $vendor->name }}</h4>
                                    <p class="text-sm text-gray-500">ID: {{ $vendor->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <p class="text-gray-700">{{ Str::limit($vendor->description, 50) }}</p>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-2"></i>
                                <span class="text-gray-700">{{ $vendor->estimated_time ?? 'Not specified' }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <i class="fas fa-globe text-gray-400 mr-2"></i>
                                <span class="font-medium text-gray-800">{{ $vendor->zones_count ?? $vendor->zones()->count() }}</span>
                                <span class="text-gray-500 text-sm ml-1">zones</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                @if($vendor->is_active)
                                    <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                                    <span class="text-green-700 font-medium">Active</span>
                                @else
                                    <div class="w-3 h-3 rounded-full bg-red-500 mr-2"></div>
                                    <span class="text-red-700 font-medium">Inactive</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.vendors.edit', $vendor) }}" 
                                   class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-all"
                                   title="Edit">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <a href="#" 
                                   class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center hover:bg-green-200 transition-all"
                                   title="View Details">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <form action="{{ route('admin.vendors.destroy', $vendor) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-all delete-btn"
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete {{ $vendor->name }}?')">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <div class="max-w-md mx-auto">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-truck text-3xl text-gray-400"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Vendors Found</h3>
                                <p class="text-gray-600 mb-6">Get started by adding your first shipping vendor.</p>
                                <a href="{{ route('admin.vendors.create') }}" 
                                   class="inline-flex items-center bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 shadow-md hover:shadow-lg">
                                    <i class="fas fa-plus mr-2"></i> Add First Vendor
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($vendors->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ $vendors->firstItem() }} to {{ $vendors->lastItem() }} of {{ $vendors->total() }} vendors
                </div>
                <div class="flex space-x-2">
                    {{ $vendors->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-600 font-medium">Active Vendors</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ \App\Models\Vendor::where('is_active', true)->count() }}
                    </p>
                </div>
                <i class="fas fa-check-circle text-indigo-400 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-600 font-medium">Total Zones</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ \App\Models\Zone::count() }}
                    </p>
                </div>
                <i class="fas fa-globe text-green-400 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-600 font-medium">Bookings Today</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ \App\Models\Booking::whereDate('created_at', today())->count() }}
                    </p>
                </div>
                <i class="fas fa-chart-line text-blue-400 text-3xl"></i>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.querySelector('input[type="text"]');
        const vendorRows = document.querySelectorAll('tbody tr');
        
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                
                vendorRows.forEach(row => {
                    const vendorName = row.querySelector('h4').textContent.toLowerCase();
                    if (vendorName.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
        
        // Status filter
        const statusFilter = document.querySelector('select');
        if (statusFilter) {
            statusFilter.addEventListener('change', function(e) {
                const status = e.target.value;
                
                vendorRows.forEach(row => {
                    if (!status) {
                        row.style.display = '';
                        return;
                    }
                    
                    const statusElement = row.querySelector('span.text-green-700, span.text-red-700');
                    if (statusElement) {
                        const vendorStatus = statusElement.textContent.toLowerCase();
                        if (vendorStatus.includes(status)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            });
        }
    });
</script>
@endpush
@endsection