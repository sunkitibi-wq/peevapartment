<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;

class CreateTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:create {name} {subdomain}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new tenant';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $subdomain = $this->argument('subdomain');

        try {
            $tenant = Tenant::create([
                'name' => $name,
                'subdomain' => $subdomain,
            ]);

            $this->info("Tenant '{$tenant->name}' created successfully with subdomain: {$tenant->subdomain}");
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error("Failed to create tenant: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
