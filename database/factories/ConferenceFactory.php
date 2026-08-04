<?php

namespace Database\Factories;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conference>
 */
class ConferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startAt = now()->addMonths(6);
        $endAt = $startAt->clone()->addDays(3);
        $cfpStartAt = $startAt->clone()->subMonths(4);
        $cfpEndAt = $cfpStartAt->clone()->addMonths(2);

        return [
            'cfp_id' => fake()->unique()->uuid(),
            'title' => fake()->Sentence(3),
            'location' => fake()->city().', '.fake()->country(),
            'description' => fake()->paragraph(),
            'url' => fake()->url(),
            'start_date' => $startAt,
            'end_date' => $endAt,
            'cfp_start_date' => $cfpStartAt,
            'cfp_end_date' => $cfpEndAt,
        ];
    }
}
