<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class AssignProductImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();

        $products->each(function (Product $p, $k) {
            // try by id first, then by sequential index
            $pathsToTry = [
                'products/product-' . $p->id . '.jpg',
                'products/product-' . ($k + 1) . '.jpg',
                'products/product-' . $p->id . '.png',
                'products/product-' . ($k + 1) . '.png',
            ];

            foreach ($pathsToTry as $path) {
                if (Storage::disk('public')->exists($path)) {
                    $p->image = $path;
                    $p->save();
                    return;
                }
            }
        });
    }
}
