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
    protected $category = ["Prebenjamines", "Benjamines", "Alevines", "Infantiles", "Cadete Junior", "Senior"];
    protected $gender = ["Female", "Male", "Mix"];
    public function definition(): array
    {
        return [
            'name' => "team - ".fake()->city(),
            'gender' => $this->gender[fake()->numberBetween(0, 2)],
            'category' => $this->category[fake()->numberBetween(0, 5)],
        ];
    }
}
