<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Categories
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Clothing', 'slug' => 'clothing'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden'],
            ['name' => 'Sports & Outdoors', 'slug' => 'sports-outdoors'],
            ['name' => 'Books', 'slug' => 'books'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $categoryIds = Category::pluck('id')->toArray();

        // 2. Seed 50,000 Products in chunks
        $faker = \Faker\Factory::create();
        
        $totalProducts = 50000;
        $chunkSize = 1000;
        
        // Truncate products first
        Product::truncate();

        $attributesSets = [
            'electronics' => ['brand' => ['Apple', 'Samsung', 'Sony', 'LG'], 'warranty' => ['1 year', '2 years']],
            'clothing' => ['size' => ['S', 'M', 'L', 'XL'], 'color' => ['Red', 'Blue', 'Black', 'White']],
            'home-garden' => ['material' => ['Wood', 'Metal', 'Plastic'], 'style' => ['Modern', 'Vintage']],
            'sports-outdoors' => ['weight' => ['1kg', '5kg', '10kg'], 'type' => ['Equipment', 'Apparel']],
            'books' => ['format' => ['Hardcover', 'Paperback', 'Ebook'], 'author' => ['John Doe', 'Jane Smith']],
        ];

        for ($i = 0; $i < $totalProducts; $i += $chunkSize) {
            $chunk = [];
            for ($j = 0; $j < $chunkSize; $j++) {
                $category = $categories[array_rand($categories)];
                $categoryId = Category::where('slug', $category['slug'])->first()->id;
                
                $attrs = [];
                if (isset($attributesSets[$category['slug']])) {
                    foreach ($attributesSets[$category['slug']] as $attrName => $values) {
                        $attrs[$attrName] = $values[array_rand($values)];
                    }
                }

                $chunk[] = [
                    'name' => $faker->words(3, true),
                    'sku' => strtoupper(Str::random(10)),
                    'category_id' => $categoryId,
                    'price' => $faker->randomFloat(2, 5, 1000),
                    'stock' => $faker->numberBetween(0, 500),
                    'attributes' => $attrs,
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString(),
                ];
            }
            Product::insert($chunk);
        }
    }
}
