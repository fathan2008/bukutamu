<?php

namespace Database\Factories;

use App\Models\Visit;
use App\Models\VisitDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VisitDocument>
 */
class VisitDocumentFactory extends Factory
{
    protected $model = VisitDocument::class;

    public function definition(): array
    {
        return [
            'visit_id' => Visit::factory(),
            'type' => fake()->randomElement(['photo', 'signature']),
            'path' => 'visit_documents/' . fake()->uuid() . '.png',
            'disk' => 'local',
        ];
    }
}
