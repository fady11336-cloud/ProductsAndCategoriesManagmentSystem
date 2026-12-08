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
        $users = User::pluck('id');
        $categories = Category::pluck('id');

        foreach (range(1, 30) as $i) {

            Product::factory()->create([
                'user_id' => $users->random(),
                'category_id' => $categories->random(),
            ]);
        }
    }
}
