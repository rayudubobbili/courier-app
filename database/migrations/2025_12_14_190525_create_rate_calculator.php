<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Service Types (must be first)
        if (!Schema::hasTable('service_types')) {
            Schema::create('service_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->decimal('multiplier', 5, 2)->default(1.00);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Vendors
        if (!Schema::hasTable('vendors')) {
            Schema::create('vendors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('logo')->nullable();
                $table->text('description')->nullable();
                $table->string('estimated_time')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 3. Countries
        if (!Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 3);
                $table->enum('type', ['domestic', 'international'])->default('international');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 4. Zones
        if (!Schema::hasTable('zones')) {
            Schema::create('zones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('zone_number')->nullable();
                $table->decimal('base_price', 10, 2)->default(0);
                $table->timestamps();
            });
        }

        // 5. Zone-Country Pivot
        if (!Schema::hasTable('zone_country')) {
            Schema::create('zone_country', function (Blueprint $table) {
                $table->id();
                $table->foreignId('zone_id')->constrained()->onDelete('cascade');
                $table->foreignId('country_id')->constrained()->onDelete('cascade');
                $table->timestamps();
                
                $table->unique(['zone_id', 'country_id']);
            });
        }

        // 6. Weight Rates (now service_types exists)
        if (!Schema::hasTable('weight_rates')) {
            Schema::create('weight_rates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
                $table->foreignId('zone_id')->constrained()->onDelete('cascade');
                $table->foreignId('service_type_id')->constrained()->onDelete('cascade');
                $table->decimal('weight', 8, 2);
                $table->decimal('price', 10, 2);
                $table->integer('transit_days');
                $table->timestamps();
                
                $table->unique(['vendor_id', 'zone_id', 'service_type_id', 'weight'], 'unique_rate_entry');
            });
        }

        // 7. Quotes
        if (!Schema::hasTable('quotes')) {
            Schema::create('quotes', function (Blueprint $table) {
                $table->id();
                $table->string('quote_number')->unique();
                $table->enum('service_type', ['domestic', 'international']);
                $table->decimal('weight', 8, 2);
                $table->foreignId('country_id')->nullable()->constrained();
                $table->foreignId('service_type_id')->constrained();
                $table->json('quote_data');
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }

        // 8. Bookings
        if (!Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();
                $table->string('booking_number')->unique();
                $table->foreignId('quote_id')->constrained();
                $table->foreignId('vendor_id')->constrained();
                $table->string('customer_name');
                $table->string('customer_email');
                $table->string('customer_phone');
                $table->text('pickup_address');
                $table->text('delivery_address');
                $table->decimal('total_amount', 10, 2);
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        // Drop in reverse order
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('quotes');
        Schema::dropIfExists('weight_rates');
        Schema::dropIfExists('zone_country');
        Schema::dropIfExists('zones');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('service_types');
    }
};