<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
use Carbon\Carbon;

class PlayerController extends Controller
{
    public function index(): string
    {
        $players = Player::all();
        return response()->json($players, 200);
    }

    public function showByName($name)
    {
        $player = Player::where('first_name', $name)->first();

        if ($player) {
            return response()->json($player, 200);
        } else {
            return response()->json([
                'msg' => "Player not found with name: " . $name,
            ], 404);
        }
    }

    public function show($id)
    {
        $player = Player::find($id);
        if ($player) {
            return response()->json($player, 200);
        } else {
            $data = [
                'msg' => "player not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }
    public function destroy($id)
    {
        $player = Player::find($id);
        if ($player) {
            $player->delete();
            return response()->json("Player with id ".$id." was deleted successfully", 200);
        } else {
            $data = [
                'msg' => "player not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }


      public function update ($id,Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|max:200',
            'last_name' => 'sometimes|max:200',
            'gender' => 'sometimes|in:female,male,other',
            'date_birth' => 'sometimes|before_or_equal:' . Carbon::now()->subYears(6),
        ]);

        $player = Player::find($id);
        if ($player) {
            if($request->has('first_name')){
                $player->first_name=$validated['first_name'];
            }
             if($request->has('last_name')){
                $player->last_name=$validated['last_name'];
            }
             if($request->has('date_birth')){
                $player->date_birthd['date_birth'];
            }
             if($request->has('gender')){
                $player->gender=$validated['gender'];
            }

            $player->save();
            return response()->json($player, 200);
        } else {
            $data = [
                'msg' => "player not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }
    public function store(Request $request)
    {

        $validated = $request->validate([
            'first_name' => 'required|max:200',
            'last_name' => 'required|max:200',
            'gender' => 'required|in:female,male,other',
            'date_birth' => 'required|before_or_equal:' . Carbon::now()->subYears(6),
        ]);
        $player = new Player();
        $player->first_name = $validated['first_name'];
        $player->last_name = $validated['last_name'];
        $player->gender = $validated['gender'];
        $player->date_birth = $validated['date_birth'];
        $player->save();

        return response()->json([
            'msg' => "User created successfully " . $player,
        ], 200);
    }
    public function show_medical_report($id)
    {
        $player = Player::find($id);
        if ($player) {
            return response()->json($player->medicalRecord, 200);
        } else {
            $data = [
                'msg' => "player not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }

    public function show_player_teams($id)
    {
        $player = Player::find($id);

        if ($player) {
            return response()->json($player->teams, 200);
        } else {
            return response()->json([
                'msg' => "player not found with id: " . $id,
            ], 404);
        }
    }
}
