<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class MonthlyBudgetFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $budget = fake()->numberBetween(
            1000000,
            10000000
        );

        $spent = fake()->numberBetween(
            0,
            (int) ($budget * 1.2)
        );

        if ($spent > $budget) {
            $status = 'over_budget';
        } elseif ($spent >= ($budget * 0.8)) {
            $status = 'completed';
        } else {
            $status = 'active';
        }

        return [

            'user_id' => User::factory(),

            'category_id' => Category::factory(),

            'month' => fake()->numberBetween(1, 12),

            'year' => now()->year,

            'budget_amount' => $budget,

            'spent_amount' => $spent,

            'warning_percentage' => 80,

            'status' => $status,

        ];
    }
}