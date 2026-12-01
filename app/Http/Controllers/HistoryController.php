<?php

namespace App\Http\Controllers;

use App\Models\AhpPeriod;
use App\Models\CalculationResult;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = CalculationResult::with([
            'order.material',
            'ahpPeriod',
            'recommendation.recommendedSupplier',
            'recommendation.decidedSupplier',
            'rankings',
        ]);

        if ($search = $request->input('search')) {
            $query->whereHas('order', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($periodId = $request->input('period_id')) {
            $query->where('ahp_period_id', $periodId);
        }

        if ($status = $request->input('status')) {
            $query->whereHas('recommendation', fn ($q) => $q->where('status', $status));
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('calculated_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('calculated_at', '<=', $dateTo);
        }

        $histories = $query->latest('calculated_at')->paginate(10)->withQueryString();
        $periods = AhpPeriod::orderByDesc('id')->get();

        return view('history.index', compact('histories', 'periods'));
    }

    public function show(CalculationResult $calculation)
    {
        $calculation->load([
            'order.material',
            'ahpPeriod.weights.criterion',
            'ahpPeriod.result',
            'rankings.supplier',
            'details.criterion',
            'recommendation.recommendedSupplier',
            'recommendation.decidedSupplier',
            'recommendation.decider',
        ]);

        return view('history.show', compact('calculation'));
    }
}
