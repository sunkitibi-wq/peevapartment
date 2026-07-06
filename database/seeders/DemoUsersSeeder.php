<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\User;
use App\Models\StaffRole;
use App\Models\StaffAccount;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('subdomain', 'abuja')->first();
        if (!$tenant) {
            $this->command->error('Abuja tenant not found.');
            return;
        }

        $password = Hash::make('password123'); // Universal password for demo users

        // 1. Create Roles & Permissions
        $roles = [
            [
                'name' => 'Admin',
                'permissions' => json_encode(['all' => true])
            ],
            [
                'name' => 'Front Desk',
                'permissions' => json_encode(['bookings.view' => true, 'bookings.create' => true, 'bookings.edit' => true, 'guests.view' => true])
            ],
            [
                'name' => 'Kitchen',
                'permissions' => json_encode(['orders.view' => true, 'orders.update' => true, 'menu.edit' => true])
            ],
            [
                'name' => 'Security',
                'permissions' => json_encode(['guests.view' => true, 'visitors.view' => true, 'visitors.create' => true])
            ]
        ];

        foreach ($roles as $r) {
            StaffRole::updateOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $r['name']],
                ['permissions' => $r['permissions']]
            );
        }

        // 2. Create Users & Staff Accounts
        $demoUsers = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@peev.com',
                'role' => 'Admin',
                'phone' => '+2348000000001'
            ],
            [
                'name' => 'Jane Desk',
                'email' => 'frontdesk@peev.com',
                'role' => 'Front Desk',
                'phone' => '+2348000000002'
            ],
            [
                'name' => 'Chef Gordon',
                'email' => 'kitchen@peev.com',
                'role' => 'Kitchen',
                'phone' => '+2348000000003'
            ],
            [
                'name' => 'Chief Security',
                'email' => 'security@peev.com',
                'role' => 'Security',
                'phone' => '+2348000000004'
            ],
            [
                'name' => 'Demo Guest',
                'email' => 'guest@example.com',
                'role' => 'Guest',
                'phone' => null
            ]
        ];

        foreach ($demoUsers as $du) {
            // Create or Update Authentication User
            User::updateOrCreate(
                ['email' => $du['email']],
                [
                    'name' => $du['name'],
                    'password' => $password,
                    'tenant_id' => $tenant->id
                ]
            );

            // Create Staff Account if not a Guest
            if ($du['role'] !== 'Guest') {
                StaffAccount::updateOrCreate(
                    ['tenant_id' => $tenant->id, 'email' => $du['email']],
                    [
                        'name' => $du['name'],
                        'role' => $du['role'],
                        'phone' => $du['phone'],
                        'password_hash' => $password,
                        'is_active' => true
                    ]
                );
            }
        }

        $this->command->info('Demo Roles and Users seeded successfully! Password for all is: password123');
    }
}
