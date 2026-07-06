<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@finora.test',
        ]);

        $this->call([
            CategorySeeder::class,
            SavingGoalSeeder::class,
            MonthlyBudgetSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}