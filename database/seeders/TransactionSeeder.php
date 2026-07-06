<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function ($user) {

            $categories = Category::where('user_id', $user->id)
                ->get()
                ->keyBy('name');

            // 12 bulan terakhir
            for ($i = 11; $i >= 0; $i--) {

                $month = Carbon::now()->subMonths($i);

                /*
                |--------------------------------------------------------------------------
                | Salary
                |--------------------------------------------------------------------------
                */

                if ($categories->has('Salary')) {

                    Transaction::create([

                        'user_id' => $user->id,

                        'category_id' => $categories['Salary']->id,

                        'title' => 'Monthly Salary',

                        'amount' => fake()->numberBetween(
                            5000000,
                            9000000
                        ),

                        'type' => 'income',

                        'transaction_date' => $month
                            ->copy()
                            ->day(1),

                        'note' => 'Monthly salary',

                        'attachment' => null,

                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Freelance
                |--------------------------------------------------------------------------
                */

                if ($categories->has('Freelance')) {

                    Transaction::factory(
                        fake()->numberBetween(0, 2)
                    )->create([

                        'user_id' => $user->id,

                        'category_id' => $categories['Freelance']->id,

                        'type' => 'income',

                        'transaction_date' => fake()->dateTimeBetween(
                            $month->copy()->startOfMonth(),
                            $month->copy()->endOfMonth()
                        ),

                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Expense Categories
                |--------------------------------------------------------------------------
                */

                foreach ([
                    'Food' => [15,25,25000,120000],
                    'Transport' => [10,20,15000,80000],
                    'Shopping' => [2,6,150000,1500000],
                    'Bills' => [2,4,150000,750000],
                    'Health' => [0,2,50000,600000],
                    'Entertainment' => [1,5,50000,500000],
                ] as $categoryName => $config) {

                    if (!$categories->has($categoryName)) {
                        continue;
                    }

                    [$minCount,$maxCount,$minAmount,$maxAmount] = $config;

                    Transaction::factory(
                        fake()->numberBetween(
                            $minCount,
                            $maxCount
                        )
                    )->create([

                        'user_id' => $user->id,

                        'category_id' => $categories[$categoryName]->id,

                        'type' => 'expense',

                        'amount' => fake()->numberBetween(
                            $minAmount,
                            $maxAmount
                        ),

                        'transaction_date' => fake()->dateTimeBetween(
                            $month->copy()->startOfMonth(),
                            $month->copy()->endOfMonth()
                        ),

                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Saving
                |--------------------------------------------------------------------------
                */

                if ($categories->has('Investment')) {

                    Transaction::factory(
                        fake()->numberBetween(1, 3)
                    )->create([

                        'user_id' => $user->id,

                        'category_id' => $categories['Investment']->id,

                        'type' => 'saving',

                        'amount' => fake()->numberBetween(
                            500000,
                            3000000
                        ),

                        'transaction_date' => fake()->dateTimeBetween(
                            $month->copy()->startOfMonth(),
                            $month->copy()->endOfMonth()
                        ),

                    ]);
                }
            }
        });
    }
}