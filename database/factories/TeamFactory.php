<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $categories = ["Prebenjamines", "Benjamines", "Alevines", "Infantiles", "Cadete Junior", "Senior"];
    protected $genero = ["female", "male", "other"];

    public function definition(): array
    {
        return [
            'name' => "team - " . fake()->city(),
            'genero' => fake()->randomElement($this->genero),
            'category' => fake()->randomElement($this->categories),
        ];
    }
}
