<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $categories = [

            // Income
            [
                'name' => 'Salary',
                'type' => 'income',
                'icon' => 'wallet',
                'color' => '#22C55E',
            ],
            [
                'name' => 'Freelance',
                'type' => 'income',
                'icon' => 'briefcase',
                'color' => '#16A34A',
            ],
            [
                'name' => 'Bonus',
                'type' => 'income',
                'icon' => 'gift',
                'color' => '#4ADE80',
            ],

            // Expense
            [
                'name' => 'Food',
                'type' => 'expense',
                'icon' => 'utensils',
                'color' => '#EF4444',
            ],
            [
                'name' => 'Transport',
                'type' => 'expense',
                'icon' => 'car',
                'color' => '#F97316',
            ],
            [
                'name' => 'Shopping',
                'type' => 'expense',
                'icon' => 'shopping-bag',
                'color' => '#EC4899',
            ],
            [
                'name' => 'Bills',
                'type' => 'expense',
                'icon' => 'receipt',
                'color' => '#DC2626',
            ],
            [
                'name' => 'Health',
                'type' => 'expense',
                'icon' => 'heart-pulse',
                'color' => '#E11D48',
            ],
            [
                'name' => 'Entertainment',
                'type' => 'expense',
                'icon' => 'film',
                'color' => '#8B5CF6',
            ],

            // Saving
            [
                'name' => 'Emergency Fund',
                'type' => 'saving',
                'icon' => 'shield',
                'color' => '#3B82F6',
            ],
            [
                'name' => 'Investment',
                'type' => 'saving',
                'icon' => 'trending-up',
                'color' => '#0EA5E9',
            ],

        ];

        $category = fake()->randomElement($categories);

        return [

            'user_id' => User::factory(),

            'name' => $category['name'],

            'type' => $category['type'],

            'icon' => $category['icon'],

            'color' => $category['color'],

            'description' => fake()->sentence(),

            'is_active' => true,

        ];
    }
}