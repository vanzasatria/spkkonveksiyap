<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\CalculationResult;
use App\Models\Criterion;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function pdf(CalculationResult $calculation)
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

        $criteria = Criterion::orderBy('sort_order')->get();

        $pdf = Pdf::loadView('reports.pdf', compact('calculation', 'criteria'))
            ->setPaper('a4', 'portrait');

        $filename = 'Laporan_SPK_' . $calculation->order->code . '.pdf';
        return $pdf->stream($filename);
    }

    public function excel(CalculationResult $calculation)
    {
        $filename = 'Laporan_SPK_' . $calculation->order->code . '.xlsx';
        return Excel::download(new ReportExport($calculation), $filename);
    }
}
