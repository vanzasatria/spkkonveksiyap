<?php

namespace App\Http\Controllers;

use App\Models\CalculationResult;
use App\Models\Criterion;
use App\Models\Supplier;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function show(CalculationResult $calculation)
    {
        $calculation->load([
            'order.material',
            'ahpPeriod.result',
            'rankings.supplier',
            'details.criterion',
            'recommendation.recommendedSupplier',
            'recommendation.decidedSupplier',
        ]);

        $criteria = Criterion::orderBy('sort_order')->get();
        $topTwo = $calculation->rankings->take(2);
        $others = $calculation->rankings->slice(2);

        return view('recommendations.show', compact('calculation', 'criteria', 'topTwo', 'others'));
    }

    public function save(Request $request, CalculationResult $calculation)
    {
        $rec = $calculation->recommendation;
        if ($rec) {
            $rec->update([
                'status' => 'disimpan',
                'notes' => $request->input('notes', $rec->notes),
            ]);
            AuditService::log('save_recommendation', 'Recommendation', $rec->id);
        }

        return back()->with('success', 'Rekomendasi berhasil disimpan ke riwayat.');
    }

    public function decide(Request $request, CalculationResult $calculation)
    {
        $data = $request->validate([
            'decided_supplier_id' => ['required', 'exists:suppliers,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $rec = $calculation->recommendation;
        if ($rec) {
            $rec->update([
                'status' => 'diputuskan',
                'decided_supplier_id' => $data['decided_supplier_id'],
                'decided_at' => now(),
                'decided_by' => Auth::id(),
                'notes' => $data['notes'] ?? $rec->notes,
            ]);

            $calculation->order->update(['status' => 'diputuskan']);
            AuditService::log('decide_supplier', 'Recommendation', $rec->id, null, $data);
        }

        return back()->with('success', 'Keputusan akhir pemilihan supplier telah disimpan.');
    }

    public function supplierDetail(CalculationResult $calculation, Supplier $supplier)
    {
        $calculation->load([
            'order.material',
            'ahpPeriod.result',
            'rankings.supplier',
            'details.criterion',
        ]);

        $ranking = $calculation->rankings->firstWhere('supplier_id', $supplier->id);
        abort_if(!$ranking, 404);

        $bestRanking = $calculation->rankings->first();
        $totalSuppliers = $calculation->rankings->count();
        $details = $calculation->details->where('supplier_id', $supplier->id);
        $criteria = Criterion::orderBy('sort_order')->get();

        return view('recommendations.supplier_detail', compact(
            'calculation',
            'supplier',
            'ranking',
            'bestRanking',
            'totalSuppliers',
            'details',
            'criteria'
        ));
    }
}
