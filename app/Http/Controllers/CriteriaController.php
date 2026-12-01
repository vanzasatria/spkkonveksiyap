<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriteriaRequest;
use App\Models\Criterion;
use App\Services\AuditService;

class CriteriaController extends Controller
{
    public function update(CriteriaRequest $request, Criterion $criterion)
    {
        $old = $criterion->toArray();
        $criterion->update($request->validated());
        AuditService::log('update_criterion', 'Criterion', $criterion->id, $old, $criterion->toArray());

        return redirect()->route('master.index')->with('success', 'Kriteria penilaian berhasil diperbarui.');
    }
}
