<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::where('name', 'admin')->firstOrFail();
        $user = Role::where('name', 'user')->firstOrFail();

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'role_id' => $admin->id,
        ]);

        User::factory()->count(10)->create([
            'role_id' => $user->id,
        ]);
    }
}
