<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SavingGoalFactory extends Factory
{
    public function definition(): array
    {
        $target = fake()->numberBetween(5000000, 50000000);

        return [

            'user_id' => User::factory(),

            'title' => fake()->randomElement([
                'Emergency Fund',
                'Vacation',
                'New Laptop',
                'Motorcycle',
                'Home Down Payment',
                'Wedding',
                'Investment',
            ]),

            'target_amount' => $target,

            'current_amount' => fake()->numberBetween(
                0,
                (int) ($target * 0.8)
            ),

            'start_date' => fake()->dateTimeBetween('-1 year', 'now'),

            'target_date' => fake()->dateTimeBetween('now', '+2 years'),

            'icon' => fake()->randomElement([
                'piggy-bank',
                'wallet',
                'home',
                'car',
                'plane',
                'laptop',
                'heart',
            ]),

            'color' => fake()->randomElement([
                '#10B981',
                '#3B82F6',
                '#F59E0B',
                '#EF4444',
                '#8B5CF6',
            ]),

            'note' => fake()->sentence(),

            'status' => fake()->randomElement([
                'active',
                'completed',
            ]),

        ];
    }
}