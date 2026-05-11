<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index() {
        return response()->json(Doctor::with('specialist')->get(), 200);
    }

    public function store(Request $request) {
        $data = Doctor::create($request->all());
        return response()->json($data, 201);
    }

    public function show($id) {
        $data = Doctor::with('specialist')->find($id);
        return $data ? response()->json($data, 200) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id) {
        $data = Doctor::find($id);
        if ($data) {
            $data->update($request->all());
            return response()->json($data, 200);
        }
        return response()->json(['message' => 'Not Found'], 404);
    }

    public function destroy($id) {
        $data = Doctor::find($id);
        if ($data) {
            $data->delete();
            return response()->json(['message' => 'Deleted'], 200);
        }
        return response()->json(['message' => 'Not Found'], 404);
    }
}