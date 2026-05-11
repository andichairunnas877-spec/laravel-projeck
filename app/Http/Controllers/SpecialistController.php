<?php

namespace App\Http\Controllers;

use App\Models\Specialist;
use Illuminate\Http\Request;

class SpecialistController extends Controller
{
    public function index() {
        return response()->json(Specialist::all(), 200);
    }

    public function store(Request $request) {
        $data = Specialist::create($request->all());
        return response()->json($data, 201);
    }

    public function show($id) {
        $data = Specialist::find($id);
        return $data ? response()->json($data, 200) : response()->json(['message' => 'Not Found'], 404);
    }

    public function update(Request $request, $id) {
        $data = Specialist::find($id);
        if ($data) {
            $data->update($request->all());
            return response()->json($data, 200);
        }
        return response()->json(['message' => 'Not Found'], 404);
    }

    public function destroy($id) {
        $data = Specialist::find($id);
        if ($data) {
            $data->delete();
            return response()->json(['message' => 'Deleted'], 200);
        }
        return response()->json(['message' => 'Not Found'], 404);
    }
}