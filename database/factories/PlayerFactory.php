<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Player>
 */
class PlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => substr($this->faker->firstName(), 0, 10),
            'apellidos' => substr($this->faker->lastName(), 0, 25),
            'dorsal' => $this->faker->unique()->numberBetween(1, 11),
            'apodo' => $this->faker->userName(),
            'club_id' => $this->faker->numberBetween(1, 3),
        ];
    }
}
