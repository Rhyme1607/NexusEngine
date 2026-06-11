<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $products = [
            [
                'name' => 'NVIDIA GeForce RTX 4090 24GB',
                'description' => 'The ultimate GeForce GPU. It brings an enormous leap in performance, efficiency, and AI-powered graphics.',
                'price' => 1599.99,
                'category' => 'Graphics Cards',
                'image_url' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Intel Core i9-14900K',
                'description' => '24 cores (8 P-cores + 16 E-cores) and 32 threads. Unlocked desktop processor for ultimate gaming.',
                'price' => 589.99,
                'category' => 'Processors',
                'image_url' => 'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ASUS ROG Swift OLED PG27AQDM',
                'description' => '27-inch 1440p OLED gaming monitor with 240Hz refresh rate and 0.03ms response time.',
                'price' => 899.00,
                'category' => 'Displays',
                'image_url' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Corsair K100 RGB Mechanical Keyboard',
                'description' => 'Optical-mechanical gaming keyboard with per-key RGB backlighting and premium aluminum frame.',
                'price' => 249.99,
                'category' => 'Keyboards',
                'image_url' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Razer Blade 16 Gaming Laptop',
                'description' => 'Intel Core i9-13950HX, NVIDIA GeForce RTX 4080, 16" Dual-Mode Mini LED Display.',
                'price' => 3599.00,
                'category' => 'Laptops',
                'image_url' => 'https://images.unsplash.com/photo-1531554694128-c4c6665f59c2?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Samsung 990 PRO 2TB NVMe SSD',
                'description' => 'PCIe Gen4 NVMe M.2 Internal Solid State Drive with read speeds up to 7,450 MB/s.',
                'price' => 189.99,
                'category' => 'Storage',
                'image_url' => 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Microsoft Windows 11 Pro',
                'description' => 'Digital License for Windows 11 Professional. Features BitLocker, Hyper-V, and Remote Desktop.',
                'price' => 199.99,
                'category' => 'Software',
                'image_url' => 'https://images.unsplash.com/photo-1629654297299-c8506221ca97?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Logitech G Pro X Superlight',
                'description' => 'Ultra-lightweight wireless gaming mouse engineered for top esports professionals.',
                'price' => 149.99,
                'category' => 'Peripherals',
                'image_url' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c3fde?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'AMD Ryzen 9 7950X3D',
                'description' => '16-core, 32-thread Desktop Processor featuring AMD 3D V-Cache Technology.',
                'price' => 699.00,
                'category' => 'Processors',
                'image_url' => 'https://images.unsplash.com/photo-1555680202-c86f0e12f086?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ASUS ROG Maximus Z790 Hero',
                'description' => 'Intel Z790 ATX gaming motherboard, 20+1 power stages, DDR5, five M.2 slots.',
                'price' => 629.99,
                'category' => 'Motherboards',
                'image_url' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Corsair Dominator Titanium 64GB DDR5',
                'description' => '2x32GB DDR5 6000MHz memory kit with custom RGB lighting and premium build.',
                'price' => 314.99,
                'category' => 'Memory',
                'image_url' => 'https://images.unsplash.com/photo-1562976540-1502f7592305?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'NZXT Kraken Elite 360 RGB',
                'description' => '360mm AIO Liquid Cooler with LCD Display and RGB Fans.',
                'price' => 299.99,
                'category' => 'Cooling',
                'image_url' => 'https://images.unsplash.com/photo-1606553801265-502a5c510860?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lian Li O11 Dynamic EVO',
                'description' => 'Mid-tower chassis with tempered glass panels and reversible design.',
                'price' => 159.99,
                'category' => 'Cases',
                'image_url' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'NVIDIA GeForce RTX 4080 SUPER',
                'description' => 'Supercharged graphics with 16GB GDDR6X memory and advanced ray tracing.',
                'price' => 999.00,
                'category' => 'Graphics Cards',
                'image_url' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Seasonic PRIME TX-1000',
                'description' => '1000W 80+ Titanium Fully Modular Power Supply.',
                'price' => 299.00,
                'category' => 'Power Supplies',
                'image_url' => 'https://images.unsplash.com/photo-1614624532983-4ce03382d63d?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Keychron Q1 Pro Wireless',
                'description' => '75% layout custom mechanical keyboard with QMK/VIA support and aluminum body.',
                'price' => 199.00,
                'category' => 'Keyboards',
                'image_url' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?q=80&w=2000&auto=format&fit=crop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Clear existing products to avoid duplicates when re-seeding
        \App\Models\Product::truncate();

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
