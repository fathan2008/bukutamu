<?php

namespace Database\Factories;

use App\Models\Visitor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visitor>
 */
class VisitorFactory extends Factory
{
    protected $model = Visitor::class;

    public function definition(): array
    {
        return [
            'name' => fake('id_ID')->name(),
            'organization' => fake()->company(),
            'phone' => fake('id_ID')->phoneNumber(),
            'signature_path' => null,
            'consent_at' => now(),
        ];
    }
}
