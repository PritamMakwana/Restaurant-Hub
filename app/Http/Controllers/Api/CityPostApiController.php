<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CityPostcode;

class CityPostApiController extends Controller
{
    public function indexcitypostcode()
    {
        return response()->json(CityPostcode::all(), 200);
    }

    public function show($id)
    {
        $cityPostcode = CityPostcode::find($id);
        if (!$cityPostcode) {
            return response()->json(['error' => 'Not Found'], 404);
        }
        return response()->json($cityPostcode, 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'country' => 'required|string',
            'city' => 'required|string',
            'postcode' => 'required|string',
            'stauts' => 'integer',
        ]);

        $cityPostcode = CityPostcode::create($data);
        return response()->json($cityPostcode, 201);
    }

    public function update(Request $request, $id)
    {
        $cityPostcode = CityPostcode::find($id);
        if (!$cityPostcode) {
            return response()->json(['error' => 'Not Found'], 404);
        }

        $data = $request->validate([
            'country' => 'string',
            'city' => 'string',
            'postcode' => 'string',
            'stauts' => 'integer',
        ]);

        $cityPostcode->update($data);
        return response()->json($cityPostcode, 200);
    }

    public function destroy($id)
    {
        $cityPostcode = CityPostcode::find($id);
        if (!$cityPostcode) {
            return response()->json(['error' => 'Not Found'], 404);
        }

        $cityPostcode->delete();
        return response()->json(['message' => 'Deleted Successfully'], 200);
    }
}
