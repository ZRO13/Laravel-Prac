<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index():string
    {
        $Teams=Team::All();
        return response()->json($Teams, 200);
    }
}
