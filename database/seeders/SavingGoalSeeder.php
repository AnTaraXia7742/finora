<?php

namespace Database\Seeders;

use App\Models\SavingGoal;
use App\Models\User;
use Illuminate\Database\Seeder;

class SavingGoalSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function ($user) {

            SavingGoal::factory(7)->create([
                'user_id' => $user->id,
            ]);

        });
    }
}