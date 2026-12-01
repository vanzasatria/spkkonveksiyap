<?php

namespace App\Services;

use App\Models\AhpPeriod;
use App\Models\CalculationDetail;
use App\Models\CalculationResult;
use App\Models\Criterion;
use App\Models\Material;
use App\Models\Order;
use App\Models\Recommendation;
use App\Models\Supplier;
use App\Models\SupplierAssessment;

class DashboardService
{
    public function getDashboardData(): array
    {
        $totalSuppliers = Supplier::count();
        $actualSuppliers = Supplier::where('status', 'aktual')->count();
        $candidateSuppliers = Supplier::where('status', 'kandidat')->count();
        $totalMaterials = Material::where('is_active', true)->count();
        $totalOrders = Order::count();
        $completedRecommendations = Recommendation::whereIn('status', ['disimpan', 'diputuskan'])->count();

        // Active AHP Period
        $activePeriod = AhpPeriod::with(['weights.criterion', 'result'])->where('is_active', true)->first();

        // Latest Calculation Result for charts and top 5
        $latestCalculation = CalculationResult::with([
            'order.material',
            'rankings.supplier',
            'ahpPeriod',
        ])->latest('calculated_at')->first();

        // Supplier KPI averages from latest assessments
        $criteriaByCode = Criterion::pluck('id', 'code');
        $avgDelivery = 0;
        $avgStock = 0;
        $avgQuality = 0;

        if (isset($criteriaByCode['C3'])) {
            $val = SupplierAssessment::where('criteria_id', $criteriaByCode['C3'])->avg('raw_value');
            $avgDelivery = $val ? round(($val / 5) * 100) : 0;
        }
        if (isset($criteriaByCode['C4'])) {
            $val = SupplierAssessment::where('criteria_id', $criteriaByCode['C4'])->avg('raw_value');
            $avgStock = $val ? round(($val / 5) * 100) : 0;
        }
        if (isset($criteriaByCode['C2'])) {
            $val = SupplierAssessment::where('criteria_id', $criteriaByCode['C2'])->avg('raw_value');
            $avgQuality = $val ? round($val, 1) : 0;
        }

        $topRanking = $latestCalculation?->rankings->first();
        $highestScore = $topRanking ? (float) $topRanking->final_score : 0.0;
        $highestSupplierName = $topRanking?->supplier?->name ?? '-';
        $highestOrderCode = $latestCalculation?->order?->code ?? '-';

        // Recent orders
        $recentOrders = Order::with('material')
            ->latest()
            ->take(5)
            ->get();

        return [
            'stats' => [
                'total_suppliers' => $totalSuppliers,
                'actual_suppliers' => $actualSuppliers,
                'candidate_suppliers' => $candidateSuppliers,
                'total_materials' => $totalMaterials,
                'total_orders' => $totalOrders,
                'completed_recommendations' => $completedRecommendations,
            ],
            'kpi' => [
                'delivery_accuracy' => $avgDelivery,
                'stock_fulfillment' => $avgStock,
                'avg_quality' => $avgQuality,
                'highest_score' => $highestScore,
                'highest_supplier' => $highestSupplierName,
                'highest_order_code' => $highestOrderCode,
            ],
            'activePeriod' => $activePeriod,
            'latestCalculation' => $latestCalculation,
            'recentOrders' => $recentOrders,
        ];
    }
}
