<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Http\Controllers\PlayerController;
use App\Models\Player;



class PlayerTest extends TestCase
{
    /**
     * A basic feature test example.
    */

    use RefreshDatabase;
      public function test_index_PlayerController(): void
    {
        $VER= env("APP_VER");
        $response = $this->get("/{$VER}/players");
        // $response = $this->get("/".$VER."/players");
        $response->assertStatus(200);
    }

    public function test_index_PlayerController_getAllPlayers():void{
        $players=Player::factory()->count(5)->create();
        $VER= env("APP_VER");
        $response = $this->get("/{$VER}/players");
        // $response = $this->get("/".$VER."/players");
        $response->assertStatus(200)->assertJsonCount(5);
    }
    public function test_index_PlayerController_getPlayer():void{
        $player=Player::factory()->create();
        $VER= env("APP_VER");
        $response = $this->get("/{$VER}/players/{$player->id}");
        // $response = $this->get("/".$VER."/players");
        $response->assertStatus(200)->assertJson(['id'=>$player->id,'frist_name'=>$player->first_name,'last_name'=>$player->last_name]);
    }

}
