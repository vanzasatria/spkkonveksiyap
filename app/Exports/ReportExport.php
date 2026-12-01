<?php

namespace App\Exports;

use App\Models\CalculationResult;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReportExport implements FromView, ShouldAutoSize
{
    public function __construct(protected CalculationResult $calculation)
    {
    }

    public function view(): View
    {
        $this->calculation->load([
            'order.material',
            'ahpPeriod.weights.criterion',
            'rankings.supplier',
            'details.criterion',
            'recommendation.recommendedSupplier',
            'recommendation.decidedSupplier',
        ]);

        return view('reports.excel', [
            'calculation' => $this->calculation,
        ]);
    }
}
