<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ensure the abuja tenant exists
        $tenant = Tenant::firstOrCreate(
            ['subdomain' => 'abuja'],
            [
                'name' => 'Peev Abuja',
                'owner_email' => 'admin@peev.local',
                'phone' => '+234800000000',
                'plan' => 'Enterprise',
                'custom_domain' => 'peev.local'
            ]
        );

        $this->call([
            DemoUsersSeeder::class,
        ]);
    }
}
