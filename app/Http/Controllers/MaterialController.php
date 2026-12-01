<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialRequest;
use App\Models\Criterion;
use App\Models\Material;
use App\Services\AuditService;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::withCount('supplierMaterials')->orderBy('code')->get();
        $criteria = Criterion::orderBy('sort_order')->get();

        return view('master.index', compact('materials', 'criteria'));
    }

    public function store(MaterialRequest $request)
    {
        $material = Material::create($request->validated());
        AuditService::log('create_material', 'Material', $material->id, null, $material->toArray());

        return redirect()->route('master.index')->with('success', 'Jenis bahan kain berhasil ditambahkan.');
    }

    public function update(MaterialRequest $request, Material $material)
    {
        $old = $material->toArray();
        $material->update($request->validated());
        AuditService::log('update_material', 'Material', $material->id, $old, $material->toArray());

        return redirect()->route('master.index')->with('success', 'Jenis bahan kain berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        if ($material->orders()->exists()) {
            return back()->with('error', 'Bahan kain tidak dapat dihapus karena sudah digunakan dalam pesanan.');
        }

        $old = $material->toArray();
        $material->delete();
        AuditService::log('delete_material', 'Material', $material->id, $old, null);

        return redirect()->route('master.index')->with('success', 'Jenis bahan kain berhasil dihapus.');
    }
}
