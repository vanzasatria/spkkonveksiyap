<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierRanking extends Model
{
    protected $fillable = [
        'calculation_result_id',
        'supplier_id',
        'final_score',
        'rank',
        'distance_from_best',
        'd_plus',
        'd_minus',
    ];

    protected function casts(): array
    {
        return [
            'final_score' => 'decimal:8',
            'distance_from_best' => 'decimal:8',
            'd_plus' => 'decimal:8',
            'd_minus' => 'decimal:8',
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
}
