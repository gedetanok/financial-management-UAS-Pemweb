<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular User
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create Income Categories
        $incomeCategories = [
            ['name' => 'Penjualan', 'type' => 'income', 'description' => 'Pendapatan dari penjualan produk/jasa'],
            ['name' => 'Investasi', 'type' => 'income', 'description' => 'Pendapatan dari hasil investasi'],
            ['name' => 'Bunga Bank', 'type' => 'income', 'description' => 'Pendapatan bunga dari tabungan/deposito'],
            ['name' => 'Pendapatan Lain', 'type' => 'income', 'description' => 'Pendapatan lainnya'],
        ];

        // Create Expense Categories
        $expenseCategories = [
            ['name' => 'Gaji Karyawan', 'type' => 'expense', 'description' => 'Biaya gaji dan tunjangan karyawan'],
            ['name' => 'Sewa Kantor', 'type' => 'expense', 'description' => 'Biaya sewa tempat usaha'],
            ['name' => 'Utilitas', 'type' => 'expense', 'description' => 'Biaya listrik, air, internet'],
            ['name' => 'Marketing', 'type' => 'expense', 'description' => 'Biaya pemasaran dan iklan'],
            ['name' => 'Operasional', 'type' => 'expense', 'description' => 'Biaya operasional umum'],
            ['name' => 'Pajak', 'type' => 'expense', 'description' => 'Pembayaran pajak'],
        ];

        foreach (array_merge($incomeCategories, $expenseCategories) as $category) {
            Category::create($category);
        }

        // Create sample transactions for the last 6 months
        $categories = Category::all();
        $incomes = $categories->where('type', 'income');
        $expenses = $categories->where('type', 'expense');

        for ($i = 0; $i < 30; $i++) {
            $date = now()->subDays(rand(0, 90));
            $isIncome = rand(0, 10) > 4; // 60% income, 40% expense

            if ($isIncome) {
                $category = $incomes->random();
                $amount = rand(500000, 5000000); // 500rb - 5jt
            } else {
                $category = $expenses->random();
                $amount = rand(100000, 2000000); // 100rb - 2jt
            }

            Transaction::withoutEvents(function () use ($admin, $user, $category, $amount, $date) {
                Transaction::create([
                    'user_id' => rand(0, 1) ? $admin->id : $user->id,
                    'category_id' => $category->id,
                    'type' => $category->type,
                    'amount' => $amount,
                    'description' => $this->getRandomDescription($category->type),
                    'transaction_date' => $date->format('Y-m-d'),
                ]);
            });
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('User: user@example.com / password');
    }

    private function getRandomDescription(string $type): string
    {
        $incomeDescriptions = [
            'Penjualan produk bulan ini',
            'Pembayaran dari klien',
            'Kontrak proyek baru',
            'Pendapatan dividen',
            'Bonus tahunan',
        ];

        $expenseDescriptions = [
            'Pembayaran gaji bulanan',
            'Biaya listrik dan internet',
            'Sewa kantor bulan ini',
            'Iklan Facebook/Google',
            'Pembelian perlengkapan kantor',
            'Biaya perjalanan dinas',
        ];

        if ($type === 'income') {
            return $incomeDescriptions[array_rand($incomeDescriptions)];
        }

        return $expenseDescriptions[array_rand($expenseDescriptions)];
    }
}
