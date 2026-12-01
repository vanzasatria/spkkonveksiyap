<?php

namespace App\Http\Controllers;

use App\Http\Requests\AhpComparisonRequest;
use App\Models\AhpPeriod;
use App\Models\Criterion;
use App\Services\AhpService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AhpController extends Controller
{
    public function __construct(protected AhpService $ahpService)
    {
    }

    public function index(Request $request)
    {
        $periods = AhpPeriod::with('result')->orderByDesc('id')->get();
        $selectedPeriodId = $request->input('period_id');

        $currentPeriod = $selectedPeriodId
            ? AhpPeriod::with(['weights.criterion', 'result'])->find($selectedPeriodId)
            : AhpPeriod::with(['weights.criterion', 'result'])->where('is_active', true)->first();

        if (!$currentPeriod) {
            $currentPeriod = $periods->first();
        }

        $criteria = Criterion::orderBy('sort_order')->get();
        $matrix = $currentPeriod ? $this->ahpService->getMatrixForPeriod($currentPeriod) : [];
        $calculation = !empty($matrix) ? $this->ahpService->calculate($matrix) : null;

        return view('ahp.index', compact('periods', 'currentPeriod', 'criteria', 'matrix', 'calculation'));
    }

    public function storePeriod(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:ahp_periods,code'],
            'name' => ['required', 'string', 'max:255'],
            'period_month' => ['required', 'integer', 'min:1', 'max:12'],
            'period_year' => ['required', 'integer', 'min:2024', 'max:2035'],
        ]);

        $period = AhpPeriod::create(array_merge($data, [
            'is_active' => false,
            'is_simulation' => false,
            'created_by' => Auth::id(),
        ]));

        AuditService::log('create_ahp_period', 'AhpPeriod', $period->id, null, $period->toArray());

        return redirect()->route('ahp.index', ['period_id' => $period->id])
            ->with('success', 'Periode AHP baru berhasil ditambahkan.');
    }

    public function activatePeriod(AhpPeriod $period)
    {
        AhpPeriod::query()->update(['is_active' => false]);
        $period->update(['is_active' => true]);

        AuditService::log('activate_ahp_period', 'AhpPeriod', $period->id);

        return redirect()->route('ahp.index', ['period_id' => $period->id])
            ->with('success', "Periode {$period->code} kini aktif untuk perhitungan SPK.");
    }

    public function calculate(AhpComparisonRequest $request)
    {
        $matrix = $request->input('matrix');
        $result = $this->ahpService->calculate($matrix);

        return response()->json($result);
    }

    public function save(AhpComparisonRequest $request)
    {
        $period = AhpPeriod::findOrFail($request->input('period_id'));
        $matrix = $request->input('matrix');

        try {
            $result = $this->ahpService->savePeriodCalculation($period, $matrix, Auth::id());
            AuditService::log('save_ahp_weights', 'AhpPeriod', $period->id, null, $result['weights']);

            return redirect()->route('ahp.index', ['period_id' => $period->id])
                ->with('success', 'Bobot AHP berhasil dihitung dan disimpan (CR = ' . number_format($result['cr'], 4, ',', '.') . ').');
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
