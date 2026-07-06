<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MonthlyBudget;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MonthlyBudgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::all()->each(function ($user) {

            // Ambil hanya kategori expense
            $categories = Category::where('user_id', $user->id)
                ->where('type', 'expense')
                ->get();

            // 12 bulan terakhir
            for ($i = 11; $i >= 0; $i--) {

                $date = Carbon::now()->subMonths($i);

                foreach ($categories as $category) {

                    $budget = fake()->numberBetween(
                        1000000,
                        7000000
                    );

                    $spent = fake()->numberBetween(
                        (int) ($budget * 0.35),
                        (int) ($budget * 1.10)
                    );

                    if ($spent > $budget) {
                        $status = 'over_budget';
                    } elseif ($spent >= ($budget * 0.8)) {
                        $status = 'completed';
                    } else {
                        $status = 'active';
                    }

                    MonthlyBudget::create([

                        'user_id' => $user->id,

                        'category_id' => $category->id,

                        'month' => $date->month,

                        'year' => $date->year,

                        'budget_amount' => $budget,

                        'spent_amount' => $spent,

                        'warning_percentage' => 80,

                        'status' => $status,

                    ]);
                }
            }
        });
    }
}