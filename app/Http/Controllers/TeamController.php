<?php

namespace App\Http\Controllers;

use App\Models\Games;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(): string
    {
        $Teams = Team::All();
        return response()->json($Teams, 200);
    }

    // combinacion de tablas unica respuesta
    public function show_teams_with_games(?int $id = null): string
    {
        if ($id == null) {
            $teams = Team::with(relations: 'games')->get();
        } else {
            $teams = Team::with(relations: 'games')->find($id);
        }
        return response()->json($teams, 200);
    }
    //     public function show_teams_latest_game(?int $id = null): string
    // {
    //     if ($id == null) {
    //         $teams = Team::with(relations: 'games')->get();

    //     } else {
    //         $teams = Team::with(relations: 'games')->find($id);

    //     }
    //     return response()->json($teams->latestGame, 200);
    // }
    public function show_teams_latest_game($id): string
    {
        $game = Team::with(relations: 'games')->find($id)->games;
        if ($game) {
            return response()->json($game,200);
        } else {
            $data = [
                'msg' => "team not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }

    public function showById($id)
    {
        $team = Team::where('id', $id)->first();

        if ($team) {
            return response()->json($team, 200);
        } else {
            return response()->json([
                'msg' => "team not found with id: " . $id,
            ], 404);
        }
    }
    public function show_team_players($id)
    {
        $team = Team::find($id);

        if ($team) {
            return response()->json($team->players, 200);
        } else {
            return response()->json([
                'msg' => "team not found with id: " . $id,
            ], 404);
        }
    }

    public function showGames($id)
    {
        $team = Team::find($id);
        if ($team) {
            return response()->json($team->games, 200);
        } else {
            $data = [
                'msg' => "team not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }
    public function destroy($id)
    {
        $team = Team::find($id);
        if ($team) {
            $team->delete();
            return response()->json("team with id " . $id . " was deleted successfully", 200);
        } else {
            $data = [
                'msg' => "team not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }


    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name' => 'sometimes|max:200',
            'category' => 'sometimes|in:Prebenjamines, Benjamines, Alevines, Infantiles, Cadete Junior, Senior',
            'genero' => 'sometimes|in:female,male,other',
        ]);

        $team = Team::find($id);
        if ($team) {
            if ($request->has('name')) {
                $team->name = $validated['name'];
            }
            if ($request->has('category')) {
                $team->category = $validated['category'];
            }

            if ($request->has('genero')) {
                $team->genero = $validated['genero'];
            }

            $team->save();
            return response()->json($team, 200);
        } else {
            $data = [
                'msg' => "team not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:200',
            'category' => 'required|in:Prebenjamines, Benjamines, Alevines, Infantiles, Cadete Junior, Senior',
            'genero' => 'required|in:female,male,other',
        ]);
        $team = new Team();
        $team->name = $validated['name'];
        $team->category = $validated['category'];
        $team->genero = $validated['genero'];
        $team->save();

        return response()->json([
            'msg' => "Team created successfully " . $team,
        ], 200);
    }
}
