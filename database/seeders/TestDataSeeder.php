<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
            'phone' => '08123456789',
            'department' => 'Admin',
        ]);

        // Create staff user
        User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'status' => 'active',
            'phone' => '08123456789',
            'department' => 'Staff',
        ]);

        // Create regular user
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
            'phone' => '08123456789',
            'department' => 'Accounting',
        ]);

        // Create categories
        $category1 = Category::create([
            'name' => 'Elektronik',
            'description' => 'Peralatan elektronik seperti laptop, proyektor, dll',
        ]);

        $category2 = Category::create([
            'name' => 'Furniture',
            'description' => 'Perabotan seperti meja, kursi, lemari, dll',
        ]);

        // Create equipment
        Equipment::create([
            'name' => 'Laptop',
            'description' => 'Laptop untuk kerja kantor',
            'category_id' => $category1->id,
            'quantity' => 5,
            'available_quantity' => 5,
            'location' => 'Ruang IT',
            'condition_percentage' => 100,
            'status' => 'active',
        ]);

        Equipment::create([
            'name' => 'Proyektor',
            'description' => 'Proyektor untuk presentasi',
            'category_id' => $category1->id,
            'quantity' => 3,
            'available_quantity' => 2,
            'location' => 'Ruang Meeting',
            'condition_percentage' => 90,
            'status' => 'active',
        ]);

        Equipment::create([
            'name' => 'Meja Kerja',
            'description' => 'Meja kerja standar',
            'category_id' => $category2->id,
            'quantity' => 10,
            'available_quantity' => 7,
            'location' => 'Gudang',
            'condition_percentage' => 80,
            'status' => 'active',
        ]);

        Equipment::create([
            'name' => 'Kursi Kantor',
            'description' => 'Kursi kantor ergonomis',
            'category_id' => $category2->id,
            'quantity' => 15,
            'available_quantity' => 10,
            'location' => 'Gudang',
            'condition_percentage' => 85,
            'status' => 'active',
        ]);
    }
}
