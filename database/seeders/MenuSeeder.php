<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::first();
        if (!$tenant) return;

        $items = [
            // ── Breakfast ───────────────────────────────────
            ['category' => 'Breakfast', 'name' => 'Continental Breakfast', 'description' => 'Toast, butter, jam, fresh juice, and your choice of tea or coffee', 'price' => 8500, 'prep_time_minutes' => 10, 'sort_order' => 1],
            ['category' => 'Breakfast', 'name' => 'English Breakfast', 'description' => 'Eggs, bacon, sausage, baked beans, grilled tomato, toast', 'price' => 12000, 'prep_time_minutes' => 15, 'sort_order' => 2],
            ['category' => 'Breakfast', 'name' => 'Nigerian Breakfast', 'description' => 'Moi moi, pap, akara, or fried yam with egg sauce', 'price' => 9500, 'prep_time_minutes' => 15, 'sort_order' => 3],
            ['category' => 'Breakfast', 'name' => 'Pancakes & Maple Syrup', 'description' => 'Fluffy buttermilk pancakes with fresh berries', 'price' => 9000, 'prep_time_minutes' => 12, 'sort_order' => 4],

            // ── Main Courses ────────────────────────────────
            ['category' => 'Main Course', 'name' => 'Grilled Tilapia', 'description' => 'Fresh tilapia with jollof rice, plantain, and garden salad', 'price' => 15000, 'prep_time_minutes' => 25, 'sort_order' => 5],
            ['category' => 'Main Course', 'name' => 'Pepper Soup', 'description' => 'Catfish pepper soup with traditional spices', 'price' => 11000, 'prep_time_minutes' => 20, 'sort_order' => 6],
            ['category' => 'Main Course', 'name' => 'Jollof Rice & Chicken', 'description' => 'Classic Nigerian jollof rice with grilled chicken', 'price' => 13000, 'prep_time_minutes' => 20, 'sort_order' => 7],
            ['category' => 'Main Course', 'name' => 'Eba & Egusi Soup', 'description' => 'Garri with melon seed soup, assorted meat, and vegetables', 'price' => 10000, 'prep_time_minutes' => 20, 'sort_order' => 8],
            ['category' => 'Main Course', 'name' => 'Fried Rice & Chicken', 'description' => 'Fried rice with mixed vegetables and fried chicken', 'price' => 12000, 'prep_time_minutes' => 20, 'sort_order' => 9],
            ['category' => 'Main Course', 'name' => 'Grilled Lamb Chops', 'description' => 'Herb-crusted lamb with mashed potatoes and seasonal vegetables', 'price' => 22000, 'prep_time_minutes' => 30, 'dietary_info' => '["contains gluten"]', 'sort_order' => 10],

            // ── Small Chops / Appetizers ────────────────────
            ['category' => 'Small Chops', 'name' => 'Samosa (4 pcs)', 'description' => 'Spiced meat or vegetable samosas', 'price' => 5000, 'prep_time_minutes' => 10, 'sort_order' => 11],
            ['category' => 'Small Chops', 'name' => 'Spring Rolls (4 pcs)', 'description' => 'Crispy spring rolls with sweet chili dip', 'price' => 4500, 'prep_time_minutes' => 10, 'sort_order' => 12],
            ['category' => 'Small Chops', 'name' => 'Chicken Wings (6 pcs)', 'description' => 'Grilled or fried with choice of sauce', 'price' => 7000, 'prep_time_minutes' => 15, 'sort_order' => 13],
            ['category' => 'Small Chops', 'name' => 'Coconut Rice', 'description' => 'Small portion of coconut rice with shrimp', 'price' => 6000, 'prep_time_minutes' => 12, 'sort_order' => 14],

            // ── Beverages ───────────────────────────────────
            ['category' => 'Beverages', 'name' => 'Zobo Drink', 'description' => 'Chilled hibiscus drink with ginger and pineapple', 'price' => 2500, 'prep_time_minutes' => 2, 'sort_order' => 15],
            ['category' => 'Beverages', 'name' => 'Chapman', 'description' => 'Non-alcoholic mixed fruit drink', 'price' => 3500, 'prep_time_minutes' => 3, 'sort_order' => 16],
            ['category' => 'Beverages', 'name' => 'Fresh Orange Juice', 'description' => 'Freshly squeezed orange juice', 'price' => 3000, 'prep_time_minutes' => 3, 'sort_order' => 17],
            ['category' => 'Beverages', 'name' => 'Chilled Coconut Water', 'description' => 'Fresh young coconut water', 'price' => 3000, 'prep_time_minutes' => 2, 'sort_order' => 18],
            ['category' => 'Beverages', 'name' => 'Coffee (Americano)', 'description' => 'Freshly brewed coffee', 'price' => 3500, 'prep_time_minutes' => 5, 'sort_order' => 19],
            ['category' => 'Beverages', 'name' => 'Tea (Assorted)', 'description' => 'Green, black, or herbal tea', 'price' => 2500, 'prep_time_minutes' => 5, 'sort_order' => 20],
            ['category' => 'Beverages', 'name' => 'Malt Drink', 'description' => 'Chilled non-alcoholic malt', 'price' => 2000, 'prep_time_minutes' => 1, 'sort_order' => 21],

            // ── Desserts ────────────────────────────────────
            ['category' => 'Desserts', 'name' => 'Chin Chin', 'description' => 'Crispy fried dough snack', 'price' => 2000, 'prep_time_minutes' => 5, 'sort_order' => 22],
            ['category' => 'Desserts', 'name' => 'Puff Puff (6 pcs)', 'description' => 'Deep-fried dough balls with powdered sugar', 'price' => 2500, 'prep_time_minutes' => 8, 'sort_order' => 23],
            ['category' => 'Desserts', 'name' => 'Ice Cream Sundae', 'description' => 'Vanilla, chocolate, or strawberry with toppings', 'price' => 4500, 'prep_time_minutes' => 3, 'sort_order' => 24],
            ['category' => 'Desserts', 'name' => 'Fruit Platter', 'description' => 'Assorted fresh seasonal fruits', 'price' => 5500, 'prep_time_minutes' => 5, 'sort_order' => 25],
        ];

        foreach ($items as $item) {
            MenuItem::create(array_merge($item, ['tenant_id' => $tenant->id]));
        }
    }
}
