<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\StaffAccount;

class StaffAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            $this->command->warn('No tenants found. Cannot seed staff accounts. Please create a tenant first.');
            return;
        }

        $defaultAccounts = [
            [
                'name' => 'System Administrator',
                'email' => 'admin@peev.com.ng',
                'role' => 'Admin',
                'phone' => '08000000001',
                'password_hash' => 'admin123',
                'is_active' => true,
            ],
            [
                'name' => 'Front Desk Reception',
                'email' => 'frontdesk@peev.com.ng',
                'role' => 'Staff',
                'phone' => '08000000002',
                'password_hash' => 'frontdesk123',
                'is_active' => true,
            ],
            [
                'name' => 'Head Chef',
                'email' => 'kitchen@peev.com.ng',
                'role' => 'Kitchen',
                'phone' => '08000000003',
                'password_hash' => 'kitchen123',
                'is_active' => true,
            ],
            [
                'name' => 'Restaurant Cashier',
                'email' => 'restaurant@peev.com.ng',
                'role' => 'Restaurant',
                'phone' => '08000000004',
                'password_hash' => 'restaurant123',
                'is_active' => true,
            ],
            [
                'name' => 'Housekeeping Supervisor',
                'email' => 'housekeeping@peev.com.ng',
                'role' => 'Staff',
                'phone' => '08000000005',
                'password_hash' => 'housekeeping123',
                'is_active' => true,
            ],
        ];

        foreach ($tenants as $tenant) {
            foreach ($defaultAccounts as $accountData) {
                // To bypass the global scope, we need to set the tenant_id directly on the model,
                // but the TenantModel global scope will automatically set it if we fake the app('tenant_id').
                // Let's just create them and manually ensure tenant_id is set.
                
                // Using withoutGlobalScopes to check if it exists so we don't duplicate
                $exists = StaffAccount::withoutGlobalScopes()
                    ->where('tenant_id', $tenant->id)
                    ->where('email', $accountData['email'])
                    ->exists();

                if (!$exists) {
                    $staff = new StaffAccount($accountData);
                    $staff->tenant_id = $tenant->id;
                    $staff->save();
                }
            }
        }

        $this->command->info('Staff accounts seeded successfully for all existing tenants.');
    }
}

