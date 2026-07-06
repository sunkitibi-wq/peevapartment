<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Apartment;
use App\Models\Tenant;

class SyncSupabaseRooms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:supabase-rooms';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Pull apartments from Supabase and insert them into MySQL';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $remoteTenantId = "d3b07384-d113-4956-a5db-e782f2324901";
        $tenant = Tenant::where('subdomain', 'abuja')->first();
        
        if (!$tenant) {
            $this->error("Tenant not found.");
            return;
        }

        $localTenantId = $tenant->id;

        $this->info("Fetching rooms from Supabase...");
        
        $response = Http::withHeaders([
            'apikey' => 'sb_publishable_Z5MNw-iCqPjfzBqS1Zx9uA_5m2bz7KU',
            'Authorization' => 'Bearer sb_publishable_Z5MNw-iCqPjfzBqS1Zx9uA_5m2bz7KU',
        ])->get("https://ydnyfovrrbpsgkrhwyji.supabase.co/rest/v1/apartments?tenant_id=eq.{$remoteTenantId}");

        if ($response->failed()) {
            $this->error("Failed to fetch from Supabase.");
            return;
        }

        $apartments = $response->json();

        // Clear existing rooms for tenant
        Apartment::where('tenant_id', $localTenantId)->delete();
        $this->info("Cleared old apartments.");

        foreach ($apartments as $apt) {
            $images = [];
            $imageUrl = null;
            
            // Map the correct images based on the name
            switch ($apt['name']) {
                case "Deluxe Room- 1 King Bed":
                    $images = ['/assets/Deluxe room- 1king bed (1).jpeg', '/assets/Deluxe room- 1king bed (2).jpeg'];
                    $imageUrl = '/assets/Deluxe room- 1king bed (1).jpeg';
                    break;
                case "Royal Executive One Bedroom Suite":
                    $images = ['/assets/1bed1.jpeg', '/assets/1bed2.jpeg', '/assets/First floor royal executive 1 bedroom suite (1).jpeg'];
                    $imageUrl = '/assets/1bed1.jpeg';
                    break;
                case "Royal Executive Two Bedroom Suite":
                    $images = ['/assets/Royal Executive Two Bedroom Suite (1).jpeg', '/assets/Royal Executive Two Bedroom Suite (2).jpeg'];
                    $imageUrl = '/assets/Royal Executive Two Bedroom Suite (1).jpeg';
                    break;
                case "King Executive Bedroom":
                    $images = ['/assets/King executive room (1).jpeg', '/assets/King executive room (2).jpeg'];
                    $imageUrl = '/assets/King executive room (1).jpeg';
                    break;
            }

            Apartment::forceCreate([
                'tenant_id' => $localTenantId,
                'name' => $apt['name'],
                'type' => $apt['type'],
                'price' => $apt['price'],
                'capacity' => $apt['guests'] ?? 2,
                'description' => $apt['description'],
                'status' => 'Available',
                'amenities' => $apt['amenities'],
                'imageUrl' => $imageUrl,
                'images' => $images,
            ]);
            $this->info("Inserted: " . $apt['name']);
        }

        $this->info("Successfully synced from Supabase!");
    }
}
