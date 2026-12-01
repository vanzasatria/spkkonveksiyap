<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhpComparison extends Model
{
    protected $fillable = [
        'ahp_period_id',
        'criteria_i_id',
        'criteria_j_id',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:4',
        ];
    }

    public function period()
    {
        return $this->belongsTo(AhpPeriod::class, 'ahp_period_id');
    }

    public function criteriaI()
    {
        return $this->belongsTo(Criterion::class, 'criteria_i_id');
    }

    public function criteriaJ()
    {
        return $this->belongsTo(Criterion::class, 'criteria_j_id');
    }
}
