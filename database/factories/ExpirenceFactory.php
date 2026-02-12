<?php

namespace Database\Factories;

use App\Models\Expirence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expirence>
 */
class ExpirenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
     protected $model = Expirence::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-10 years', '-2 years');
        $end   = $this->faker->dateTimeBetween($start, 'now');

        return [
            'companyName' => $this->faker->company(),
            'jobTitle'    => $this->faker->jobTitle(),
            'jobDetails'  => $this->faker->paragraph(3),
            'startAt'     => $start,
            'endAt'       => $end,
        ];
    }
}
