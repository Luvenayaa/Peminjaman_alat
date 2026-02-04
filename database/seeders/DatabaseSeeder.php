<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Loan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
            'phone' => '081234567890',
            'department' => 'Management',
        ]);

        // Create Staff User
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'status' => 'active',
            'phone' => '081234567891',
            'department' => 'Maintenance',
        ]);

        // Create Regular Users
        User::create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
            'phone' => '081234567892',
            'department' => 'Engineering',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
            'phone' => '081234567893',
            'department' => 'Design',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Alat-alat elektronik'],
            ['name' => 'Perkakas', 'description' => 'Alat perkakas manual'],
            ['name' => 'Mesin', 'description' => 'Mesin dan peralatan berat'],
            ['name' => 'Laboratorium', 'description' => 'Peralatan laboratorium'],
            ['name' => 'Kantor', 'description' => 'Peralatan kantor'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Equipment
        $equipment = [
            ['name' => 'Laptop Dell', 'category_id' => 1, 'quantity' => 5, 'location' => 'Ruang IT', 'condition_percentage' => 90],
            ['name' => 'Proyektor', 'category_id' => 1, 'quantity' => 3, 'location' => 'Ruang Meeting', 'condition_percentage' => 85],
            ['name' => 'Bor Listrik', 'category_id' => 2, 'quantity' => 10, 'location' => 'Gudang A', 'condition_percentage' => 80],
            ['name' => 'Gergaji Mesin', 'category_id' => 2, 'quantity' => 4, 'location' => 'Gudang A', 'condition_percentage' => 75],
            ['name' => 'Excavator', 'category_id' => 3, 'quantity' => 2, 'location' => 'Lapangan', 'condition_percentage' => 88],
            ['name' => 'Mikroskop', 'category_id' => 4, 'quantity' => 6, 'location' => 'Lab Sains', 'condition_percentage' => 95],
            ['name' => 'pH Meter', 'category_id' => 4, 'quantity' => 8, 'location' => 'Lab Sains', 'condition_percentage' => 92],
            ['name' => 'Printer Canon', 'category_id' => 5, 'quantity' => 4, 'location' => 'Ruang Kantor', 'condition_percentage' => 85],
            ['name' => 'Dispenser Air', 'category_id' => 5, 'quantity' => 3, 'location' => 'Pantry', 'condition_percentage' => 80],
        ];

        foreach ($equipment as $item) {
            $item['available_quantity'] = $item['quantity'];
            $item['status'] = 'active';
            $item['description'] = 'Alat berkualitas tinggi untuk keperluan kerja';
            Equipment::create($item);
        }

        // Create Sample Loans
        $user = User::where('role', 'user')->first();
        $adminUser = User::where('role', 'admin')->first();
        
        if ($user && $adminUser) {
            Loan::create([
                'user_id' => $user->id,
                'equipment_id' => 1,
                'quantity' => 1,
                'loan_date' => now()->subDays(5),
                'due_date' => now()->addDays(5),
                'status' => 'borrowed',
                'approved_by' => $adminUser->id,
                'approved_at' => now()->subDays(4),
                'notes' => 'Untuk presentasi project',
            ]);

            Loan::create([
                'user_id' => $user->id,
                'equipment_id' => 6,
                'quantity' => 2,
                'loan_date' => now()->subDays(10),
                'due_date' => now()->subDays(2),
                'return_date' => now()->subDays(1),
                'status' => 'returned',
                'approved_by' => $adminUser->id,
                'approved_at' => now()->subDays(9),
                'notes' => 'Untuk riset lab',
            ]);

            Loan::create([
                'user_id' => $user->id,
                'equipment_id' => 8,
                'quantity' => 1,
                'loan_date' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'pending',
                'notes' => 'Untuk kebutuhan kantor',
            ]);
        }
    }
}

