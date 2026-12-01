<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Material;
use App\Models\Supplier;
use App\Models\SupplierMaterial;
use App\Services\AuditService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if ($status === 'simulasi') {
                $query->where('is_simulation', true);
            } elseif (in_array($status, ['aktual', 'kandidat', 'tidak_aktif'])) {
                $query->where('status', $status);
            }
        }

        if ($city = $request->input('city')) {
            $query->where('city', $city);
        }

        $suppliers = $query->orderBy('code')->paginate(10)->withQueryString();

        $counts = [
            'all' => Supplier::count(),
            'aktual' => Supplier::where('status', 'aktual')->count(),
            'kandidat' => Supplier::where('status', 'kandidat')->count(),
            'simulasi' => Supplier::where('is_simulation', true)->count(),
        ];

        $cities = Supplier::select('city')->distinct()->orderBy('city')->pluck('city');

        return view('suppliers.index', compact('suppliers', 'counts', 'cities'));
    }

    public function create()
    {
        $nextCode = 'S-' . str_pad(Supplier::count() + 1, 3, '0', STR_PAD_LEFT);
        return view('suppliers.create', compact('nextCode'));
    }

    public function store(SupplierRequest $request)
    {
        $supplier = Supplier::create(array_merge($request->validated(), [
            'is_simulation' => false,
        ]));

        AuditService::log('create_supplier', 'Supplier', $supplier->id, null, $supplier->toArray());

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load([
            'supplierMaterials.material',
            'assessments.order.material',
            'assessments.criterion',
            'rankings.calculationResult.order.material',
        ]);

        $materials = Material::where('is_active', true)->orderBy('code')->get();

        return view('suppliers.show', compact('supplier', 'materials'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $old = $supplier->toArray();
        $supplier->update($request->validated());

        AuditService::log('update_supplier', 'Supplier', $supplier->id, $old, $supplier->toArray());

        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $old = $supplier->toArray();
        $supplier->delete();

        AuditService::log('delete_supplier', 'Supplier', $supplier->id, $old, null);

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus.');
    }

    public function attachMaterial(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'material_id' => ['required', 'exists:materials,id'],
            'specification' => ['nullable', 'string', 'max:255'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'stock_capacity' => ['required', 'numeric', 'min:0'],
            'lead_time_days' => ['required', 'integer', 'min:1'],
        ]);

        SupplierMaterial::updateOrCreate(
            [
                'supplier_id' => $supplier->id,
                'material_id' => $data['material_id'],
                'specification' => $data['specification'] ?? '',
            ],
            [
                'unit_price' => $data['unit_price'],
                'stock_capacity' => $data['stock_capacity'],
                'lead_time_days' => $data['lead_time_days'],
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Penawaran bahan kain berhasil ditambahkan ke supplier.');
    }

    public function detachMaterial(Supplier $supplier, SupplierMaterial $supplierMaterial)
    {
        if ($supplierMaterial->supplier_id === $supplier->id) {
            $supplierMaterial->delete();
        }
        return back()->with('success', 'Penawaran bahan kain dihapus.');
    }
}
