<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Staff>
 */
class StaffFactory extends Factory
{
    protected $model = Staff::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'nip' => fake()->unique()->numerify('19########'),
            'name' => fake('id_ID')->name(),
            'position' => fake()->randomElement(['Guru', 'Kepala Sekolah', 'Tata Usaha', 'Security', 'Staf Administrasi']),
            'department' => fake()->randomElement(['Pengajian', 'Tata Usaha', 'Keuangan', 'Kesiswaan', 'Sarana dan Prasarana']),
            'phone' => fake('id_ID')->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'photo_path' => null,
            'is_active' => true,
        ];
    }
}
