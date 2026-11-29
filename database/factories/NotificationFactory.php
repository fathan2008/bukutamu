<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'visit_id' => Visit::factory(),
            'channel' => fake()->randomElement(['whatsapp', 'email']),
            'recipient' => fake('id_ID')->phoneNumber(),
            'message' => fake()->sentence(),
            'status' => fake()->randomElement(['pending', 'sent', 'failed']),
            'sent_at' => now(),
            'error' => null,
            'attempts' => 1,
        ];
    }
}
