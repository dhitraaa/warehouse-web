<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::orderBy('name')->get();

        return response()->json(['data' => $units]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:100|unique:units,name',
            'symbol' => 'required|string|max:20',
        ]);

        $unit = Unit::create([
            'name'      => $request->name,
            'symbol'    => $request->symbol,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Satuan berhasil dibuat.',
            'data'    => $unit
        ], 201);
    }

    public function show($id)
    {
        $unit = Unit::find($id);

        if (!$unit) {
            return response()->json(['message' => 'Satuan tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $unit]);
    }

    public function update(Request $request, $id)
    {
        $unit = Unit::find($id);

        if (!$unit) {
            return response()->json(['message' => 'Satuan tidak ditemukan.'], 404);
        }

        $request->validate([
            'name'      => 'sometimes|string|max:100|unique:units,name,' . $id,
            'symbol'    => 'sometimes|string|max:20',
            'is_active' => 'sometimes|boolean',
        ]);

        $unit->update($request->only(['name', 'symbol', 'is_active']));

        return response()->json([
            'message' => 'Satuan berhasil diupdate.',
            'data'    => $unit
        ]);
    }

    public function destroy($id)
    {
        $unit = Unit::find($id);

        if (!$unit) {
            return response()->json(['message' => 'Satuan tidak ditemukan.'], 404);
        }

        $unit->update(['is_active' => false]);

        return response()->json([
            'message' => 'Satuan berhasil dinonaktifkan.'
        ]);
    }
}