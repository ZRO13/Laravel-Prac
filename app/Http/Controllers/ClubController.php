<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    public function index():string
    {
        $clubs=Club::all();
        return response()->json($clubs, 200);
    }
}
