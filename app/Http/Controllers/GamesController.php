<?php

namespace App\Http\Controllers;

use App\Models\Games;
use Illuminate\Http\Request;

class GamesController extends Controller
{
    public function index(): string
    {
        $games = Games::all();
        return response()->json($games, 200);
    }
       public function showById($id)
    {
        $game = Games::where('id', $id)->first();

        if ($game) {
            return response()->json($game, 200);
        } else {
            return response()->json([
                'msg' => "game not found with id: " . $id,
            ], 404);
        }
    }
      public function show_team_by_id($id)
    {
        $game = Games::where('id', $id)->first();

        if ($game) {
            return response()->json($game->team, 200);
        } else {
            return response()->json([
                'msg' => "game not found with id: " . $id,
            ], 404);
        }
    }
}
