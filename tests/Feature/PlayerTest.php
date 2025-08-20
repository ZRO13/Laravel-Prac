<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Http\Controllers\PlayerController;

class PlayerTest extends TestCase
{
    /**
     * A basic feature test example.
     */

      public function test_index_PlayerController(): void
    {$VER= env("APP_VER");
        $response = $this->get("/{$VER}/players");
        // $response = $this->get("/".$VER."/players");
        $response->assertStatus(404);
    }
}
