<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssessmentRequest;
use App\Models\AhpPeriod;
use App\Models\Criterion;
use App\Models\Material;
use App\Models\Order;
use App\Models\SupplierAssessment;
use App\Services\AuditService;
use App\Services\TopsisService;
use App\Services\SupplierMatchService;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function __construct(
    protected SupplierMatchService $matchService,
    protected TopsisService $topsisService
) {
}

    public function show(Order $order)
    {
        $order->load('material');
        $materials = Material::where('is_active', true)->orderBy('code')->get();
        $criteria = Criterion::orderBy('sort_order')->get();
        $activePeriod = AhpPeriod::with(['weights.criterion', 'result'])->where('is_active', true)->first();

        $matchedOffers = $this->matchService->matchSuppliersForOrder($order);
        $existingAssessments = SupplierAssessment::where('order_id', $order->id)
            ->get()
            ->groupBy('supplier_id');

        $latestCalculation = $order->latestCalculation()
            ->with(['rankings.supplier', 'details.criterion', 'ahpPeriod', 'recommendation'])
            ->first();

        return view('orders.ranking', compact(
            'order',
            'materials',
            'criteria',
            'activePeriod',
            'matchedOffers',
            'existingAssessments',
            'latestCalculation'
        ));
    }

    public function calculate(AssessmentRequest $request, Order $order)
    {
        $activePeriod = AhpPeriod::with(['weights', 'result'])->where('is_active', true)->first();

        if (!$activePeriod || ($activePeriod->result && !$activePeriod->result->is_consistent)) {
            return back()->with('error', 'Periode AHP aktif belum tersedia atau belum konsisten (CR > 0,10).');
        }

        $assessmentsData = $request->input('assessments', []);

        foreach ($assessmentsData as $supplierId => $criteriaValues) {
            foreach ($criteriaValues as $criteriaId => $rawValue) {
                SupplierAssessment::updateOrCreate(
                    [
                        'order_id' => $order->id,
                        'supplier_id' => $supplierId,
                        'criteria_id' => $criteriaId,
                    ],
                    ['raw_value' => (float) $rawValue]
                );
            }
        }

        try {
            $calc = $this->topsisService->calculateForOrder(
    $order,
    $activePeriod,
    Auth::id()
);
            AuditService::log(
    'calculate_topsis',
    'CalculationResult',
    $calc->id,
    null,
    ['order_id' => $order->id]
);

            return redirect()->route('orders.ranking', $order)
    ->with('success', 'Perhitungan AHP-TOPSIS berhasil dijalankan.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
