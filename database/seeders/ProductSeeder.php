<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Fetching products from Fake Store API...');

        $response = Http::get('https://fakestoreapi.com/products');

        if (! $response->successful()) {
            $this->command->error('Failed to fetch products: ' . $response->status());
            return;
        }

        $products = $response->json();

        DB::beginTransaction();
        try {
            foreach ($products as $item) {
                $title = $item['title'] ?? 'Untitled';
                $categoryName = $item['category'] ?? 'uncategorized';
                $categorySlug = Str::slug($categoryName);

                $category = DB::table('categories')->where('slug', $categorySlug)->first();

                if (! $category) {
                    $categoryId = DB::table('categories')->insertGetId([
                        'name' => $categoryName,
                        'slug' => $categorySlug,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $categoryId = $category->id;
                }

                $slug = Str::slug($title);

                // Ensure slug uniqueness by appending product id from API if duplicate
                $exists = DB::table('products')->where('slug', $slug)->exists();
                if ($exists) {
                    $slug = $slug.'-'.$item['id'];
                }

                $stock = 0;
                if (isset($item['rating']) && isset($item['rating']['count'])) {
                    $stock = (int) $item['rating']['count'];
                }

                $productData = [
                    'name' => $title,
                    'slug' => $slug,
                    'description' => $item['description'] ?? null,
                    'price' => isset($item['price']) ? (float) $item['price'] : 0.0,
                    'stock' => $stock,
                    'image' => $item['image'] ?? null,
                    'category_id' => $categoryId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                DB::table('products')->insert($productData);
            }

            DB::commit();
            $this->command->info('Imported ' . count($products) . ' products.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('ProductSeeder failed: ' . $e->getMessage());
            $this->command->error('ProductSeeder failed: ' . $e->getMessage());
        }
    }
}
