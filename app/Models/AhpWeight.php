<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhpWeight extends Model
{
    protected $fillable = [
        'ahp_period_id',
        'criteria_id',
        'normalized_avg',
        'weight',
        'lambda_contribution',
    ];

    protected function casts(): array
    {
        return [
            'normalized_avg' => 'decimal:6',
            'weight' => 'decimal:6',
            'lambda_contribution' => 'decimal:6',
        ];
    }

    public function period()
    {
        return $this->belongsTo(AhpPeriod::class, 'ahp_period_id');
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class, 'criteria_id');
    }
}
