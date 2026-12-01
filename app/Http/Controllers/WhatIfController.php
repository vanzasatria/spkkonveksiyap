<?php

namespace App\Http\Controllers;

use App\Http\Requests\WhatIfRequest;
use App\Models\Criterion;
use App\Models\Order;
use App\Services\AuditService;
use App\Services\WhatIfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WhatIfController extends Controller
{
    public function __construct(protected WhatIfService $whatIfService)
    {
    }

    public function index(Request $request)
    {
        $orders = Order::with('material')
            ->whereHas('calculationResults')
            ->latest()
            ->get();

        $selectedOrderId = $request->input('order_id');
        $order = $selectedOrderId
            ? Order::with(['material', 'latestCalculation.rankings.supplier', 'latestCalculation.ahpPeriod'])->find($selectedOrderId)
            : $orders->first()?->load(['material', 'latestCalculation.rankings.supplier', 'latestCalculation.ahpPeriod']);

        $criteria = Criterion::orderBy('sort_order')->get();
        $initialWeights = [];
        $initialResults = [];

        if ($order && $order->latestCalculation) {
            $snapshot = $order->latestCalculation->weights_snapshot ?? [];
            foreach ($criteria as $c) {
                $initialWeights[$c->code] = round(($snapshot[$c->code] ?? 0) * 100);
            }

            foreach ($order->latestCalculation->rankings as $r) {
                $initialResults[] = [
                    'supplier_id' => $r->supplier_id,
                    'supplier_name' => $r->supplier->name,
                    'original_rank' => $r->rank,
                    'simulated_rank' => $r->rank,
                    'original_score' => (float) $r->final_score,
                    'simulated_score' => (float) $r->final_score,
                    'rank_change' => 0,
                ];
            }
        }

        return view('whatif.index', compact('orders', 'order', 'criteria', 'initialWeights', 'initialResults'));
    }

    public function simulate(WhatIfRequest $request)
    {
        $order = Order::findOrFail($request->input('order_id'));

        try {
            $results = $this->whatIfService->simulate($order, $request->input('weights'));

            return response()->json([
                'status' => 'ok',
                'results' => $results,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function save(WhatIfRequest $request)
    {
        $order = Order::findOrFail($request->input('order_id'));
        $weights = $request->input('weights');
        $scenarioType = $request->input('scenario_type', 'custom');
        $name = $request->input('name', 'Simulasi ' . now()->format('d/m/Y H:i'));

        $results = $this->whatIfService->simulate($order, $weights);
        $sim = $this->whatIfService->saveSimulation($order, $name, $scenarioType, $weights, $results, Auth::id());

        AuditService::log('save_whatif', 'WhatIfSimulation', $sim->id);

        return back()->with('success', 'Skenario simulasi What-If berhasil disimpan.');
    }
}
