<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamPlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        // Obtener todos los teams y players
        $teams = Team::all();
        $players = Player::all();

        // Por ejemplo, asignar aleatoriamente jugadores a equipos
        foreach ($teams as $team) {
            // Adjunta 3 jugadores aleatorios a cada equipo
            $team->players()->attach(
                ids: $players->random(3)->pluck('id')->toArray()
            );

}
    }}
