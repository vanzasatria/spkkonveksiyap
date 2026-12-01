<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculationDetail extends Model
{
    protected $fillable = [
        'calculation_result_id',
        'supplier_id',
        'criteria_id',
        'raw_value',
        'normalized_value',
        'weighted_value',
    ];

    protected function casts(): array
    {
        return [
            'raw_value' => 'decimal:2',
            'normalized_value' => 'decimal:6',
            'weighted_value' => 'decimal:6',
        ];
    }

    public function calculationResult()
    {
        return $this->belongsTo(CalculationResult::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class, 'criteria_id');
    }
}
