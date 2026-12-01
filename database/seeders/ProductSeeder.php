<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'title' => 'Neon Tetra (Paracheirodon innesi)',
                'description' => 'Peaceful schooling freshwater fish well suited for planted community aquariums.',
                'arrival_date' => '2026-11-20',
                'location' => 'Fish Room A - Vilnius',
                'price' => 2.40,
                'stock' => 120,
                'category' => 'fish',
            ],
            [
                'title' => 'Anubias Barteri on Driftwood',
                'description' => 'Hardy aquatic plant attached to natural driftwood; thrives in low to moderate light.',
                'arrival_date' => '2026-11-22',
                'location' => 'Plant Tank B - Vilnius',
                'price' => 11.50,
                'stock' => 35,
                'category' => 'plants',
            ],
            [
                'title' => 'Canister Filter 1200 L/h',
                'description' => 'Quiet external filter with multi-stage mechanical and biological filtration for tanks up to 350L.',
                'arrival_date' => '2026-11-18',
                'location' => 'Equipment Rack 1 - Kaunas',
                'price' => 89.00,
                'stock' => 14,
                'category' => 'equipment',
            ],
            [
                'title' => 'Spirulina Micro Granules 100g',
                'description' => 'Color-enhancing daily food rich in spirulina and vitamins for omnivorous aquarium fish.',
                'arrival_date' => '2026-11-25',
                'location' => 'Dry Goods Shelf 3 - Vilnius',
                'price' => 7.90,
                'stock' => 60,
                'category' => 'food',
            ],
            [
                'title' => 'German Blue Ram (Mikrogeophagus ramirezi)',
                'description' => 'Colorful dwarf cichlid requiring warm, clean water and gentle tank mates.',
                'arrival_date' => '2026-11-28',
                'location' => 'Fish Room B - Vilnius',
                'price' => 9.80,
                'stock' => 24,
                'category' => 'fish',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
