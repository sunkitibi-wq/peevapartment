<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Apartment;

class MockDataSeeder extends Seeder
{
    public function run()
    {
        $tenantId = '019ee734-076f-7206-9716-d0c182a52ab8';
        Apartment::where('tenant_id', $tenantId)->delete();

        $rooms = [
            [
                'tenant_id' => $tenantId,
                'name' => 'Executive Single Bedroom',
                'type' => 'Executive Stay',
                'capacity' => 2,
                'price' => 200000,
                'description' => 'A premium single bedroom with executive finishing for guests who want extra comfort. Featuring a dedicated work desk, kitchen access, and premium interior designed for the modern professional.',
                'status' => 'Available',
                'amenities' => ['Wi-Fi', 'Kitchen Access', 'Work Desk', 'Premium Interior', 'Air Conditioning', 'Smart TV'],
                'imageUrl' => '/assets/executive-room.jpg',
                'images' => [
                    '/assets/executive-room.jpg',
                    'https://images.unsplash.com/photo-1560185007-c5ca9d2c014d?q=80&w=1600&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?q=80&w=1600&auto=format&fit=crop'
                ]
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Deluxe Room- 1 King Bed',
                'type' => 'Deluxe Comfort',
                'capacity' => 2,
                'price' => 150000,
                'description' => 'A premium deluxe room designed for comfort and relaxation, featuring a luxurious king-sized bed, sleek finishes, and a cozy setup. Complete with standard one-room apartment facilities to ensure a comfortable and restful stay.',
                'status' => 'Available',
                'amenities' => ['Wi-Fi', 'Air Conditioning', 'Smart TV', 'Clean Bathroom', '24/7 Power', 'Kitchenette', 'Daily Housekeeping'],
                'imageUrl' => '/assets/Deluxe room- 1king bed (1).jpeg',
                'images' => [
                    '/assets/Deluxe room- 1king bed (1).jpeg',
                    '/assets/Deluxe room- 1king bed (2).jpeg',
                    '/assets/Deluxe room- 1king bed (3).jpeg',
                    '/assets/Deluxe room- 1king bed (4).jpeg',
                    '/assets/Deluxe room- 1king bed (5).jpeg',
                    '/assets/Deluxe room- 1king bed (6).jpeg'
                ]
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Royal Executive Two Bedroom Suite',
                'type' => 'Royal Suite',
                'capacity' => 4,
                'price' => 450000,
                'description' => 'Experience unmatched luxury and sophistication in the Royal Executive Two Bedroom Suite. Specially designed with high-end finishes, an expansive living area, a dedicated dining room, fully-equipped kitchen, and complete premium amenities for an elite experience.',
                'status' => 'Available',
                'amenities' => ['2 Bedrooms', '2 Bathrooms', 'Living Area', 'Dining Room', 'Full Kitchen', 'Wi-Fi', 'Smart TV', 'Air Conditioning', '24/7 Power', 'Premium Interior', 'Daily Housekeeping'],
                'imageUrl' => '/assets/Royal Executive Two Bedroom Suite (3).jpeg',
                'images' => [
                    '/assets/Royal Executive Two Bedroom Suite (3).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (1).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (2).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (4).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (5).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (6).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (7).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (8).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (9).jpeg',
                    '/assets/Royal Executive Two Bedroom Suite (10).jpeg'
                ]
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'Royal Executive One Bedroom Suite',
                'type' => 'Royal Suite',
                'capacity' => 2,
                'price' => 250000,
                'description' => 'Experience unmatched premium comfort and elegance in the Royal Executive One Bedroom Suite. It features a spacious layout with a separate living room, dining room, fully-equipped kitchen, and complete royal suite amenities for an exceptional stay.',
                'status' => 'Available',
                'amenities' => ['1 Bedroom', '1 Bathroom', 'Living Room', 'Dining Room', 'Full Kitchen', 'Wi-Fi', 'Smart TV', 'Air Conditioning', '24/7 Power', 'Premium Interior', 'Daily Housekeeping'],
                'imageUrl' => '/assets/1bed3.jpeg',
                'images' => [
                    '/assets/1bed3.jpeg', '/assets/1bed1.jpeg', '/assets/1bed2.jpeg', '/assets/1bed4.jpeg', '/assets/1bed5.jpeg',
                    '/assets/First floor royal executive 1 bedroom suite (2).jpeg',
                    '/assets/First floor royal executive 1 bedroom suite (1).jpeg',
                    '/assets/First floor royal executive 1 bedroom suite (3).jpeg',
                    '/assets/First floor royal executive 1 bedroom suite (4).jpeg',
                    '/assets/First floor royal executive 1 bedroom suite (5).jpeg',
                    '/assets/First floor royal executive 1 bedroom suite (6).jpeg',
                    '/assets/3rd floor royal executive 1 bedroom suite (1).jpeg',
                    '/assets/3rd floor royal executive 1 bedroom suite (2).jpeg',
                    '/assets/3rd floor royal executive 1 bedroom suite (3).jpeg',
                    '/assets/3rd floor royal executive 1 bedroom suite (4).jpeg',
                    '/assets/3rd floor royal executive 1 bedroom suite (5).jpeg',
                    '/assets/3rd floor royal executive 1 bedroom suite (6).jpeg'
                ]
            ],
            [
                'tenant_id' => $tenantId,
                'name' => 'King Executive Bedroom',
                'type' => 'Executive Comfort',
                'capacity' => 2,
                'price' => 250000,
                'description' => 'A premium King Executive Bedroom designed for sophisticated comfort and top-tier relaxation. It comes equipped with a plush king-sized bed, high-end contemporary finishes, and complete standard facilities for a luxurious experience.',
                'status' => 'Available',
                'amenities' => ['King Size Bed', 'Dining Area', 'Wi-Fi', 'Air Conditioning', 'Smart TV', 'Clean Bathroom', '24/7 Power', 'Kitchenette', 'Daily Housekeeping'],
                'imageUrl' => '/assets/King executive room (1).jpeg',
                'images' => [
                    '/assets/King executive room (1).jpeg',
                    '/assets/King executive room (2).jpeg',
                    '/assets/King executive room (3).jpeg',
                    '/assets/King executive room (4).jpeg',
                    '/assets/King executive room (5).jpeg',
                    '/assets/King executive room (6).jpeg',
                    '/assets/King executive room (7).jpeg'
                ]
            ]
        ];

        foreach ($rooms as $r) {
            Apartment::create($r);
        }
    }
}