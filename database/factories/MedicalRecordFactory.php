<?php

namespace Database\Factories;

use App\Models\Player;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedicalRecord>
 */
class MedicalRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $blood_type=["A","B","AB","O"];
    public function definition(): array
    {$players=Player::all();
        return [
            'medical_public_id'=>fake()->md5(),
            'allergies'=>fake()->sentence(6),
            'injuries'=>fake()->sentence(12),

'blood_type' => Arr::random($this->blood_type),
            'player_id'=>$players[fake()->numberBetween(0,count($players)-1)]->id,

        ];
    }
}
