<?php

namespace Database\Factories;

use App\Models\Disbursement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Disbursement>
 */
class DisbursementFactory extends Factory
{
    protected $model = Disbursement::class;

    public function definition(): array
    {
        return [
            'disbursed_at' => fake()->dateTimeBetween('-20 days', 'now'),
            'amount' => fake()->randomElement([50000, 100000, 150000, 250000, 500000]),
            'description' => fake()->randomElement([
                '50 Nasi Box Masjid Al-Ikhlas',
                'Paket sembako untuk warga terdampak banjir',
                'Konsumsi shalat subuh berjamaah',
                'Bingkisan untuk anak yatim',
            ]),
            'photo_path' => null,
        ];
    }
}
