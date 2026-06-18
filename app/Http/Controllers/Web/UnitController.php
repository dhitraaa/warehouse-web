<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Http\Requests\Web\StoreUnitRequest;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::withCount(['items' => function ($q) {
            $q->where('is_active', true);
        }]);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('symbol', 'like', '%' . $request->search . '%');
            });
        }

        $units = $query->orderBy('name', 'asc')->paginate(10);
        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(StoreUnitRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        Unit::create($data);
        return redirect()->route('admin.units.index')->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(StoreUnitRequest $request, Unit $unit)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? $request->is_active : true;

        $unit->update($data);
        return redirect()->route('admin.units.index')->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        if ($unit->items()->where('is_active', true)->exists()) {
            return redirect()->route('admin.units.index')->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh barang aktif.');
        }

        $unit->delete();
        return redirect()->route('admin.units.index')->with('success', 'Satuan berhasil dihapus.');
    }
}
