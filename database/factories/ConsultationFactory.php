<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConsultationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'consultant_id' => User::factory(),
            'entrepreneur_id' => User::factory(),
            'topic' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'scheduled_at' => now()->addDays(2),
            'duration' => 60,
            'price' => $this->faker->randomFloat(2, 50, 500),
            'status' => 'pending',
            // 'payment_status' => 'unpaid',
            'payment_status' => 'pending',
        ];
    }
}
