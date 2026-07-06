<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Apartment;

class TempRoomSeeder extends Seeder
{
    public function run()
    {
        $tenantId = '019ee734-076f-7206-9716-d0c182a52ab8';

        Apartment::create([
            'tenant_id' => $tenantId,
            'name' => 'Standard Single',
            'type' => 'Standard Room',
            'capacity' => 1,
            'price' => 80000,
            'description' => 'A comfortable single room.',
            'status' => 'Available',
            'amenities' => []
        ]);

        Apartment::create([
            'tenant_id' => $tenantId,
            'name' => 'Deluxe Double',
            'type' => 'Deluxe Comfort',
            'capacity' => 2,
            'price' => 150000,
            'description' => 'Spacious double room for couples.',
            'status' => 'Available',
            'amenities' => []
        ]);

        Apartment::create([
            'tenant_id' => $tenantId,
            'name' => 'Executive Two-Bedroom',
            'type' => 'Executive Stay',
            'capacity' => 4,
            'price' => 320000,
            'description' => 'Luxury suite with two bedrooms.',
            'status' => 'Available',
            'amenities' => []
        ]);
    }
}