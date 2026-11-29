<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\Visit;
use App\Models\VisitCategory;
use App\Models\Visitor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    protected $model = Visit::class;

    public function definition(): array
    {
        $visitor = Visitor::factory()->create();
        $staff = Staff::factory()->create();
        $category = VisitCategory::factory()->create();
        $visitNumber = 'VIS-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        $qrToken = Str::random(40);
        $checkInAt = now();

        return [
            'visitor_id' => $visitor->id,
            'staff_id' => $staff->id,
            'visit_category_id' => $category->id,
            'visit_number' => $visitNumber,
            'qr_token' => $qrToken,
            'check_in_at' => $checkInAt,
            'check_out_at' => null,
            'duration_minutes' => null,
            'status' => 'checked_in',
            'purpose' => fake()->sentence(),
        ];
    }
}
