<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $type = fake()->randomElement([
            'income',
            'expense',
            'saving',
        ]);

        $titles = [

            'income' => [
                'Monthly Salary',
                'Freelance Project',
                'Bonus',
                'Investment Return',
            ],

            'expense' => [
                'Lunch',
                'Dinner',
                'Fuel',
                'Electric Bill',
                'Internet',
                'Shopping',
                'Coffee',
                'Movie',
                'Medicine',
            ],

            'saving' => [
                'Emergency Fund',
                'Monthly Saving',
                'Investment Deposit',
            ],

        ];

        return [

            // nanti akan dioverride di Seeder
            'user_id' => 1,

            'category_id' => 1,

            'title' => fake()->randomElement($titles[$type]),

            'amount' => match ($type) {

                'income' => fake()->numberBetween(1000000, 10000000),

                'expense' => fake()->numberBetween(15000, 750000),

                'saving' => fake()->numberBetween(100000, 3000000),

            },

            'type' => $type,

            'transaction_date' => fake()->dateTimeBetween(
                '-12 months',
                'now'
            ),

            'note' => fake()->optional()->sentence(),

            'attachment' => null,

        ];
    }
}