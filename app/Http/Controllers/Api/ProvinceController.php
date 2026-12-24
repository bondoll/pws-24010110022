<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Province::orderBy('code')->paginate(10),
        ]);
    }

    public function show(Province $province)
    {
        return response()->json([
            'data' => $province,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10',
            'name' => 'required|string|max:255',
        ]);

        $province = Province::create($validated);

        return response()->json(['data' => $province], 201);
    }

    public function update(Request $request, Province $province)
    {
        $validated = $request->validate([
            'code' => 'sometimes|required|string|max:10',
            'name' => 'sometimes|required|string|max:255',
        ]);

        $province->update($validated);

        return response()->json(['data' => $province]);
    }

    public function destroy(Province $province)
    {
        $province->delete();

        return response()->noContent();
    }
}