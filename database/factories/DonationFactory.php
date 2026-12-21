<?php

namespace Database\Factories;

use App\Models\Donation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    protected $model = Donation::class;

    public function definition(): array
    {
        $anonymous = fake()->boolean(40);

        return [
            'name' => $anonymous ? null : fake()->firstName().' '.fake()->lastName(),
            'is_anonymous' => $anonymous,
            'amount' => fake()->randomElement([5000, 10000, 20000, 25000, 50000, 100000, 250000]),
            'prayer' => fake()->optional(0.7)->sentence(8),
            'prayer_count' => fake()->numberBetween(0, 350),
            'proof_path' => null,
            'status' => Donation::STATUS_APPROVED,
            'source' => 'form',
            'method' => fake()->randomElement(['qris', 'transfer']),
            'note' => null,
            'donated_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => Donation::STATUS_PENDING]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => ['status' => Donation::STATUS_REJECTED, 'note' => 'Bukti transfer tidak sesuai']);
    }
}
