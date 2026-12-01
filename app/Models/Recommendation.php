<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $fillable = [
        'calculation_result_id',
        'recommended_supplier_id',
        'notes',
        'status',
        'decided_supplier_id',
        'decided_at',
        'decided_by',
    ];

    protected function casts(): array
    {
        return [
            'decided_at' => 'datetime',
        ];
    }

    public function calculationResult()
    {
        return $this->belongsTo(CalculationResult::class);
    }

    public function recommendedSupplier()
    {
        return $this->belongsTo(Supplier::class, 'recommended_supplier_id');
    }

    public function decidedSupplier()
    {
        return $this->belongsTo(Supplier::class, 'decided_supplier_id');
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
