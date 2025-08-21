<?php

namespace Database\Factories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 */
class GamesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $teams=Team::all();
        return [

'is_home'=>fake()->boolean,
'pts_team'=>fake()->numberBetween(50,90),
'pts_op_team'=>fake()->numberBetween(50,90),
'name_op_team_op'=>fake()->sentence(3),
'date_play'=>fake()->dateTimeBetween('-12 months','now')->format('Y-m-d'),
'team_id'=>$teams[fake()->numberBetween(0,count($teams)-1)]->id,
        ];
    }
}
