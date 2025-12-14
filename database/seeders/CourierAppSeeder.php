<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceType;
use App\Models\Vendor;
use App\Models\Country;
use App\Models\Zone;
use App\Models\WeightRate;
use Illuminate\Support\Facades\DB;

class CourierAppSeeder extends Seeder
{
    public function run(): void
    {
        // Clear tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        WeightRate::truncate();
        DB::table('zone_country')->truncate();
        Zone::truncate();
        Country::truncate();
        Vendor::truncate();
        ServiceType::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // 1. Service Types
        $serviceTypes = [
            ['name' => 'Medicine', 'multiplier' => 1.5, 'description' => 'Temperature controlled pharmaceuticals'],
            ['name' => 'Bulk Shipment', 'multiplier' => 0.9, 'description' => 'Large volume shipments with discount'],
            ['name' => 'Dangerous Goods', 'multiplier' => 2.0, 'description' => 'Hazardous materials handling'],
            ['name' => 'Mix Shipment', 'multiplier' => 1.1, 'description' => 'Mixed cargo shipments'],
            ['name' => 'Commercial Shipment', 'multiplier' => 1.0, 'description' => 'Business to business shipments'],
            ['name' => 'Electronics', 'multiplier' => 1.3, 'description' => 'Fragile electronics handling'],
        ];

        foreach ($serviceTypes as $type) {
            ServiceType::create($type);
        }

        // 2. Vendors
        $vendors = [
            [
                'name' => 'FastExpress',
                'estimated_time' => '2-4 business days',
                'description' => 'Premium express delivery service worldwide',
                'is_active' => true,
            ],
            [
                'name' => 'GlobalLogistics',
                'estimated_time' => '5-7 business days',
                'description' => 'Economical shipping solutions for businesses',
                'is_active' => true,
            ],
            [
                'name' => 'SecureShip',
                'estimated_time' => '3-5 business days',
                'description' => 'Secure handling specialists for sensitive cargo',
                'is_active' => true,
            ],
            [
                'name' => 'EcoTransit',
                'estimated_time' => '7-10 business days',
                'description' => 'Environmentally friendly shipping options',
                'is_active' => true,
            ],
        ];

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }

        // 3. Countries
        $countries = [
            // International
            ['name' => 'United States', 'code' => 'US', 'type' => 'international', 'is_active' => true],
            ['name' => 'United Kingdom', 'code' => 'UK', 'type' => 'international', 'is_active' => true],
            ['name' => 'Canada', 'code' => 'CA', 'type' => 'international', 'is_active' => true],
            ['name' => 'Australia', 'code' => 'AU', 'type' => 'international', 'is_active' => true],
            ['name' => 'Germany', 'code' => 'DE', 'type' => 'international', 'is_active' => true],
            ['name' => 'France', 'code' => 'FR', 'type' => 'international', 'is_active' => true],
            ['name' => 'Japan', 'code' => 'JP', 'type' => 'international', 'is_active' => true],
            
            // Domestic (treated as "cities" for demo)
            ['name' => 'New York', 'code' => 'NY', 'type' => 'domestic', 'is_active' => true],
            ['name' => 'Los Angeles', 'code' => 'LA', 'type' => 'domestic', 'is_active' => true],
            ['name' => 'Chicago', 'code' => 'CH', 'type' => 'domestic', 'is_active' => true],
            ['name' => 'Houston', 'code' => 'HO', 'type' => 'domestic', 'is_active' => true],
            ['name' => 'Miami', 'code' => 'MI', 'type' => 'domestic', 'is_active' => true],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }

        // 4. Zones for each vendor
        $vendorZones = [
            // FastExpress zones
            ['vendor_id' => 1, 'name' => 'Zone A - Americas', 'zone_number' => 'FEX-A', 'base_price' => 15.00],
            ['vendor_id' => 1, 'name' => 'Zone B - Europe', 'zone_number' => 'FEX-B', 'base_price' => 20.00],
            ['vendor_id' => 1, 'name' => 'Zone C - Asia Pacific', 'zone_number' => 'FEX-C', 'base_price' => 25.00],
            
            // GlobalLogistics zones
            ['vendor_id' => 2, 'name' => 'Zone 1 - North America', 'zone_number' => 'GLO-1', 'base_price' => 12.00],
            ['vendor_id' => 2, 'name' => 'Zone 2 - Europe', 'zone_number' => 'GLO-2', 'base_price' => 15.00],
            ['vendor_id' => 2, 'name' => 'Zone 3 - Domestic', 'zone_number' => 'GLO-DOM', 'base_price' => 8.00],
            
            // SecureShip zones
            ['vendor_id' => 3, 'name' => 'Secure Zone 1', 'zone_number' => 'SEC-1', 'base_price' => 30.00],
            ['vendor_id' => 3, 'name' => 'Secure Zone 2', 'zone_number' => 'SEC-2', 'base_price' => 35.00],
            
            // EcoTransit zones
            ['vendor_id' => 4, 'name' => 'Green Zone Global', 'zone_number' => 'ECO-G', 'base_price' => 18.00],
        ];

        foreach ($vendorZones as $zone) {
            Zone::create($zone);
        }

        // 5. Attach countries to zones
        $zoneCountries = [
            // FastExpress Zone A (Americas)
            ['zone_id' => 1, 'country_id' => 1], // US
            ['zone_id' => 1, 'country_id' => 3], // Canada
            
            // FastExpress Zone B (Europe)
            ['zone_id' => 2, 'country_id' => 2], // UK
            ['zone_id' => 2, 'country_id' => 5], // Germany
            ['zone_id' => 2, 'country_id' => 6], // France
            
            // FastExpress Zone C (Asia Pacific)
            ['zone_id' => 3, 'country_id' => 4], // Australia
            ['zone_id' => 3, 'country_id' => 7], // Japan
            
            // GlobalLogistics Zone 1 (North America)
            ['zone_id' => 4, 'country_id' => 1], // US
            ['zone_id' => 4, 'country_id' => 3], // Canada
            
            // GlobalLogistics Zone 2 (Europe)
            ['zone_id' => 5, 'country_id' => 2], // UK
            ['zone_id' => 5, 'country_id' => 5], // Germany
            
            // GlobalLogistics Domestic Zone
            ['zone_id' => 6, 'country_id' => 8],  // New York
            ['zone_id' => 6, 'country_id' => 9],  // Los Angeles
            ['zone_id' => 6, 'country_id' => 10], // Chicago
            ['zone_id' => 6, 'country_id' => 11], // Houston
            ['zone_id' => 6, 'country_id' => 12], // Miami
            
            // SecureShip Zone 1
            ['zone_id' => 7, 'country_id' => 1], // US
            ['zone_id' => 7, 'country_id' => 2], // UK
            
            // SecureShip Zone 2
            ['zone_id' => 8, 'country_id' => 5], // Germany
            ['zone_id' => 8, 'country_id' => 7], // Japan
            
            // EcoTransit Global Zone
            ['zone_id' => 9, 'country_id' => 1], // US
            ['zone_id' => 9, 'country_id' => 2], // UK
            ['zone_id' => 9, 'country_id' => 4], // Australia
        ];

        foreach ($zoneCountries as $zc) {
            DB::table('zone_country')->insert($zc);
        }

        // 6. Create sample weight rates
        $this->createSampleRates();

        $this->command->info('Courier app data seeded successfully!');
    }

    private function createSampleRates(): void
    {
        // Common weight increments
        $weights = [0.5, 1.0, 2.0, 5.0, 10.0, 20.0, 30.0, 50.0];
        
        // Get all data
        $vendors = Vendor::all();
        $serviceTypes = ServiceType::all();
        $zones = Zone::all();
        
        foreach ($vendors as $vendor) {
            $vendorZones = $zones->where('vendor_id', $vendor->id);
            
            foreach ($vendorZones as $zone) {
                foreach ($serviceTypes as $serviceType) {
                    $baseMultiplier = $serviceType->multiplier;
                    
                    foreach ($weights as $index => $weight) {
                        // Base price calculation
                        $basePrice = $zone->base_price;
                        $weightPrice = $basePrice * ($weight / 5); // Simple linear pricing
                        
                        // Adjust for vendor type
                        if ($vendor->id == 1) { // FastExpress
                            $finalPrice = $weightPrice * 1.2; // Premium
                            $transitDays = rand(2, 4);
                        } elseif ($vendor->id == 2) { // GlobalLogistics
                            $finalPrice = $weightPrice * 0.9; // Economy
                            $transitDays = rand(5, 7);
                        } elseif ($vendor->id == 3) { // SecureShip
                            $finalPrice = $weightPrice * 1.5; // Premium secure
                            $transitDays = rand(3, 5);
                        } else { // EcoTransit
                            $finalPrice = $weightPrice * 1.1; // Eco premium
                            $transitDays = rand(7, 10);
                        }
                        
                        // Apply service type multiplier
                        $finalPrice *= $baseMultiplier;
                        
                        WeightRate::create([
                            'vendor_id' => $vendor->id,
                            'zone_id' => $zone->id,
                            'service_type_id' => $serviceType->id,
                            'weight' => $weight,
                            'price' => round($finalPrice, 2),
                            'transit_days' => $transitDays,
                        ]);
                    }
                }
            }
        }
    }
}