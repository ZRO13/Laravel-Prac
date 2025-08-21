<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class MedicalReportController extends Controller
{

  public function index(): string
    {
        $medical_records = MedicalRecord::all();
        return response()->json($medical_records, 200);
    }
      public function showById($id)
    {
        $medicalRecord = MedicalRecord::find($id);
        if ($medicalRecord) {
            return response()->json($medicalRecord, 200);
        } else {
            $data = [
                'msg' => "medicalRecord not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }
       public function show_medical_player($id)
    {
        $medicalRecord = MedicalRecord::find($id);
        if ($medicalRecord) {
            return response()->json($medicalRecord->player, 200);
        } else {
            $data = [
                'msg' => "player not fount with medical redcord id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }

}
