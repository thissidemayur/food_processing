<?php

namespace Database\Seeders;

use App\Models\StorageZone;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierAndZoneSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'Fresh Farms Ltd', 'contact_person' => 'Rajesh Kumar', 'email' => 'rajesh@freshfarms.com', 'phone' => '9876543210', 'is_active' => true],
            ['name' => 'Green Harvest Co', 'contact_person' => 'Priya Sharma', 'email' => 'priya@greenharvest.com', 'phone' => '9876543211', 'is_active' => true],
            ['name' => 'Organic Roots Inc', 'contact_person' => 'Amit Singh', 'email' => 'amit@organicroots.com', 'phone' => '9876543212', 'is_active' => true],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['name' => $supplier['name']], $supplier);
        }

        $zones = [
            ['name' => 'Zone A - Frozen', 'location' => 'Block A', 'temperature_zone' => 'frozen', 'capacity_units' => 500, 'used_units' => 120, 'min_temperature' => -25.0, 'max_temperature' => -18.0, 'is_active' => true],
            ['name' => 'Zone B - Chilled', 'location' => 'Block B', 'temperature_zone' => 'chilled', 'capacity_units' => 800, 'used_units' => 300, 'min_temperature' => 0.0, 'max_temperature' => 4.0, 'is_active' => true],
            ['name' => 'Zone C - Ambient', 'location' => 'Block C', 'temperature_zone' => 'ambient', 'capacity_units' => 1000, 'used_units' => 50, 'min_temperature' => 15.0, 'max_temperature' => 25.0, 'is_active' => true],
        ];

        foreach ($zones as $zone) {
            StorageZone::firstOrCreate(['name' => $zone['name']], $zone);
        }
    }
}