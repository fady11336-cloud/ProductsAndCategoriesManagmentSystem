<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $categories = Category::pluck('id');

        foreach (range(1, 30) as $i) {

            Product::factory()->create([
                'category_id' => $categories->random(),
            ]);
        }
    }
}
