<?php

namespace Database\Factories;

use App\Models\VisitCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<VisitCategory>
 */
class VisitCategoryFactory extends Factory
{
    protected $model = VisitCategory::class;

    public function definition(): array
    {
        $name = fake()->randomElement([
            'Rapat dengan Guru',
            'Rapat dengan Kepala Sekolah',
            'Keperluan Administrasi',
            'Kerja Sama Sekolah',
            'Pengiriman Dokumen',
            'Kunjungan Orang Tua',
            'Keperluan Lainnya',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(4),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
