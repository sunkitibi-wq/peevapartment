<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Apartment;
use App\Models\Booking;
use App\Models\StaffJob;
use App\Models\RestaurantOrder;
use App\Models\GymMember;
use App\Models\PoolVisitor;
use App\Models\HelpdeskTicket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('subdomain', 'abuja')->first();
        if (!$tenant) {
            $this->command->error('Abuja tenant not found. Please create it first.');
            return;
        }

        // Delete old demo apartments to avoid duplicates and conflicts
        Apartment::where('tenant_id', $tenant->id)->delete();

        // Apartments
        $execSingleImages = [
            '/assets/single (1).jpeg', '/assets/single (2).jpeg', '/assets/single (3).jpeg', '/assets/single (4).jpeg', '/assets/single (5).jpeg', '/assets/single (6).jpeg', '/assets/single (7).jpeg', '/assets/single (8).jpeg', '/assets/single (9).jpeg'
        ];
        $deluxeImages = [
            '/assets/Deluxe room- 1king bed (1).jpeg', '/assets/Deluxe room- 1king bed (2).jpeg', '/assets/Deluxe room- 1king bed (3).jpeg', '/assets/Deluxe room- 1king bed (4).jpeg', '/assets/Deluxe room- 1king bed (5).jpeg', '/assets/Deluxe room- 1king bed (6).jpeg'
        ];
        $royalOneImages = [
            '/assets/First floor royal executive 1 bedroom suite (1).jpeg', '/assets/First floor royal executive 1 bedroom suite (2).jpeg', '/assets/First floor royal executive 1 bedroom suite (3).jpeg', '/assets/First floor royal executive 1 bedroom suite (4).jpeg', '/assets/First floor royal executive 1 bedroom suite (5).jpeg', '/assets/First floor royal executive 1 bedroom suite (6).jpeg',
            '/assets/3rd floor royal executive 1 bedroom suite (1).jpeg', '/assets/3rd floor royal executive 1 bedroom suite (2).jpeg', '/assets/3rd floor royal executive 1 bedroom suite (3).jpeg', '/assets/3rd floor royal executive 1 bedroom suite (4).jpeg', '/assets/3rd floor royal executive 1 bedroom suite (5).jpeg', '/assets/3rd floor royal executive 1 bedroom suite (6).jpeg'
        ];
        $royalTwoImages = [
            '/assets/Royal Executive Two Bedroom Suite (1).jpeg', '/assets/Royal Executive Two Bedroom Suite (2).jpeg', '/assets/Royal Executive Two Bedroom Suite (3).jpeg', '/assets/Royal Executive Two Bedroom Suite (4).jpeg', '/assets/Royal Executive Two Bedroom Suite (5).jpeg', '/assets/Royal Executive Two Bedroom Suite (6).jpeg', '/assets/Royal Executive Two Bedroom Suite (7).jpeg', '/assets/Royal Executive Two Bedroom Suite (8).jpeg', '/assets/Royal Executive Two Bedroom Suite (9).jpeg', '/assets/Royal Executive Two Bedroom Suite (10).jpeg'
        ];
        $kingExecImages = [
            '/assets/King executive room (1).jpeg', '/assets/King executive room (2).jpeg', '/assets/King executive room (3).jpeg', '/assets/King executive room (4).jpeg', '/assets/King executive room (5).jpeg', '/assets/King executive room (6).jpeg', '/assets/King executive room (7).jpeg'
        ];

        $execSingleDesc = 'A premium single bedroom with executive finishing for guests who want extra comfort. Featuring a dedicated work desk, kitchen access, and premium interior designed for the modern professional.';
        $deluxeDesc = 'A premium deluxe room designed for comfort and relaxation, featuring a luxurious king-sized bed, sleek finishes, and a cozy setup.';
        $royalOneDesc = 'Experience unmatched premium comfort and elegance in the Royal Executive One Bedroom Suite. It features a spacious layout with a separate living room, dining room, fully-equipped kitchen.';
        $royalTwoDesc = 'Experience unmatched luxury and sophistication in the Royal Executive Two Bedroom Suite. Specially designed with high-end finishes, an expansive living area, a dedicated dining room, fully-equipped kitchen.';
        $kingExecDesc = 'A premium King Executive Bedroom designed for sophisticated comfort and top-tier relaxation. It comes equipped with a plush king-sized bed, high-end contemporary finishes.';

        $execSingleAmen = ["Wi-Fi", "Breakfast Included", "Kitchen Access", "Work Desk", "Premium Interior", "Air Conditioning", "Smart TV"];
        $deluxeAmen = ["Wi-Fi", "Breakfast Included", "Air Conditioning", "Smart TV", "Clean Bathroom", "24/7 Power", "Kitchenette", "Daily Housekeeping"];
        $royalOneAmen = ["1 Bedroom", "1 Bathroom", "Living Room", "Dining Room", "Full Kitchen", "Wi-Fi", "Breakfast Included", "Smart TV", "Air Conditioning"];
        $royalTwoAmen = ["2 Bedrooms", "2 Bathrooms", "Living Area", "Dining Room", "Full Kitchen", "Wi-Fi", "Breakfast Included", "Smart TV", "Air Conditioning"];
        $kingExecAmen = ["King Size Bed", "Dining Area", "Wi-Fi", "Breakfast Included", "Air Conditioning", "Smart TV", "Clean Bathroom", "24/7 Power"];

        $apartments = [
            // Wing A
            ['name' => '01', 'type' => 'Executive Single Bedroom', 'price' => 200000, 'capacity' => 2, 'status' => 'Available', 'description' => $execSingleDesc, 'amenities' => $execSingleAmen, 'imageUrl' => '/assets/single (1).jpeg', 'images' => $execSingleImages],
            ['name' => '11', 'type' => 'Executive Single Bedroom', 'price' => 200000, 'capacity' => 2, 'status' => 'Available', 'description' => $execSingleDesc, 'amenities' => $execSingleAmen, 'imageUrl' => '/assets/single (1).jpeg', 'images' => $execSingleImages],
            ['name' => '12', 'type' => 'Deluxe Room- 1 King Bed', 'price' => 150000, 'capacity' => 2, 'status' => 'Available', 'description' => $deluxeDesc, 'amenities' => $deluxeAmen, 'imageUrl' => '/assets/Deluxe room- 1king bed (1).jpeg', 'images' => $deluxeImages],
            ['name' => '13', 'type' => 'Deluxe Room- 1 King Bed', 'price' => 150000, 'capacity' => 2, 'status' => 'Available', 'description' => $deluxeDesc, 'amenities' => $deluxeAmen, 'imageUrl' => '/assets/Deluxe room- 1king bed (1).jpeg', 'images' => $deluxeImages],
            ['name' => '21', 'type' => 'Royal Executive One Bedroom Suite', 'price' => 250000, 'capacity' => 2, 'status' => 'Available', 'description' => $royalOneDesc, 'amenities' => $royalOneAmen, 'imageUrl' => '/assets/First floor royal executive 1 bedroom suite (1).jpeg', 'images' => $royalOneImages],
            ['name' => '22', 'type' => 'Royal Executive One Bedroom Suite', 'price' => 250000, 'capacity' => 2, 'status' => 'Available', 'description' => $royalOneDesc, 'amenities' => $royalOneAmen, 'imageUrl' => '/assets/First floor royal executive 1 bedroom suite (1).jpeg', 'images' => $royalOneImages],
            ['name' => '31', 'type' => 'Royal Executive Two Bedroom Suite', 'price' => 450000, 'capacity' => 4, 'status' => 'Available', 'description' => $royalTwoDesc, 'amenities' => $royalTwoAmen, 'imageUrl' => '/assets/Royal Executive Two Bedroom Suite (1).jpeg', 'images' => $royalTwoImages],

            // Wing B
            ['name' => '110', 'type' => 'Executive Single Bedroom', 'price' => 200000, 'capacity' => 2, 'status' => 'Available', 'description' => $execSingleDesc, 'amenities' => $execSingleAmen, 'imageUrl' => '/assets/single (1).jpeg', 'images' => $execSingleImages],
            ['name' => '111', 'type' => 'Executive Single Bedroom', 'price' => 200000, 'capacity' => 2, 'status' => 'Available', 'description' => $execSingleDesc, 'amenities' => $execSingleAmen, 'imageUrl' => '/assets/single (1).jpeg', 'images' => $execSingleImages],
            ['name' => '112', 'type' => 'Deluxe Room- 1 King Bed', 'price' => 150000, 'capacity' => 2, 'status' => 'Available', 'description' => $deluxeDesc, 'amenities' => $deluxeAmen, 'imageUrl' => '/assets/Deluxe room- 1king bed (1).jpeg', 'images' => $deluxeImages],
            ['name' => '113', 'type' => 'Deluxe Room- 1 King Bed', 'price' => 150000, 'capacity' => 2, 'status' => 'Available', 'description' => $deluxeDesc, 'amenities' => $deluxeAmen, 'imageUrl' => '/assets/Deluxe room- 1king bed (1).jpeg', 'images' => $deluxeImages],
            ['name' => '211', 'type' => 'Royal Executive One Bedroom Suite', 'price' => 250000, 'capacity' => 2, 'status' => 'Available', 'description' => $royalOneDesc, 'amenities' => $royalOneAmen, 'imageUrl' => '/assets/First floor royal executive 1 bedroom suite (1).jpeg', 'images' => $royalOneImages],
            ['name' => '222', 'type' => 'Royal Executive Two Bedroom Suite', 'price' => 450000, 'capacity' => 4, 'status' => 'Available', 'description' => $royalTwoDesc, 'amenities' => $royalTwoAmen, 'imageUrl' => '/assets/Royal Executive Two Bedroom Suite (1).jpeg', 'images' => $royalTwoImages],
            ['name' => '311', 'type' => 'King Executive Bedroom', 'price' => 250000, 'capacity' => 2, 'status' => 'Available', 'description' => $kingExecDesc, 'amenities' => $kingExecAmen, 'imageUrl' => '/assets/King executive room (1).jpeg', 'images' => $kingExecImages],
        ];

        foreach ($apartments as $apt) {
            Apartment::updateOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $apt['name']],
                $apt
            );
        }

        // Bookings
        $bookings = [
            ['guestName' => 'John Doe', 'roomNumber' => '102', 'roomType' => 'Standard Room', 'checkIn' => Carbon::now()->subDays(2), 'checkOut' => Carbon::now()->addDays(3), 'status' => 'Checked In', 'amount' => 750.00, 'amountPaid' => 750.00, 'paymentStatus' => 'Paid'],
            ['guestName' => 'Jane Smith', 'roomNumber' => '301', 'roomType' => 'Penthouse', 'checkIn' => Carbon::now()->subDays(1), 'checkOut' => Carbon::now()->addDays(4), 'status' => 'Checked In', 'amount' => 4000.00, 'amountPaid' => 2000.00, 'paymentStatus' => 'Partial'],
            ['guestName' => 'Alice Johnson', 'roomNumber' => '101', 'roomType' => 'Standard Room', 'checkIn' => Carbon::now()->addDays(5), 'checkOut' => Carbon::now()->addDays(10), 'status' => 'Confirmed', 'amount' => 750.00, 'amountPaid' => 0.00, 'paymentStatus' => 'Unpaid'],
        ];

        foreach ($bookings as $b) {
            Booking::updateOrCreate(
                ['tenant_id' => $tenant->id, 'guestName' => $b['guestName']],
                $b
            );
        }

        // Staff Jobs
        $jobs = [
            ['title' => 'Clean Room 101', 'department' => 'Housekeeping', 'priority' => 'High', 'assignedTo' => 'Mary', 'status' => 'Pending'],
            ['title' => 'Fix AC in Room 201', 'department' => 'Maintenance', 'priority' => 'Critical', 'assignedTo' => 'John', 'status' => 'In Progress'],
            ['title' => 'Restock Minibar in 202', 'department' => 'F&B', 'priority' => 'Medium', 'assignedTo' => 'David', 'status' => 'Completed'],
        ];
        
        foreach ($jobs as $j) {
            StaffJob::updateOrCreate(
                ['tenant_id' => $tenant->id, 'title' => $j['title']],
                $j
            );
        }

        // Restaurant Orders
        $orders = [
            ['room_number' => '102', 'table_number' => null, 'items' => json_encode(['Burger', 'Fries', 'Coke']), 'status' => 'Delivered', 'total_amount' => 25.50],
            ['room_number' => null, 'table_number' => 'T-5', 'items' => json_encode(['Steak', 'Wine']), 'status' => 'Preparing', 'total_amount' => 85.00],
        ];
        
        DB::table('restaurant_orders')->where('tenant_id', $tenant->id)->delete();
        foreach ($orders as $o) {
            RestaurantOrder::create(array_merge($o, ['tenant_id' => $tenant->id]));
        }

        // Gym Members
        DB::table('gym_members')->where('tenant_id', $tenant->id)->delete();
        GymMember::create(['tenant_id' => $tenant->id, 'name' => 'Bob Builder', 'membership_type' => 'Premium', 'status' => 'Active', 'joined_at' => Carbon::now()->subMonths(2)]);
        
        // Pool Visitors
        DB::table('pool_visitors')->where('tenant_id', $tenant->id)->delete();
        PoolVisitor::create(['tenant_id' => $tenant->id, 'guest_name' => 'Jane Smith', 'room_number' => '301', 'entry_time' => Carbon::now()->subHours(1), 'exit_time' => null]);
        
        // Helpdesk
        DB::table('helpdesk_tickets')->where('tenant_id', $tenant->id)->delete();
        HelpdeskTicket::create(['tenant_id' => $tenant->id, 'guestName' => 'John Doe', 'subject' => 'Extra Towels Please', 'category' => 'Request', 'status' => 'Open', 'date' => Carbon::now()]);

        $this->command->info('Demo data seeded successfully for Peev Abuja!');
    }
}
