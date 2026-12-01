<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhpResult extends Model
{
    protected $fillable = [
        'ahp_period_id',
        'lambda_max',
        'ci',
        'ri',
        'cr',
        'is_consistent',
        'calculated_at',
        'calculated_by',
    ];

    protected function casts(): array
    {
        return [
            'lambda_max' => 'decimal:6',
            'ci' => 'decimal:6',
            'ri' => 'decimal:4',
            'cr' => 'decimal:6',
            'is_consistent' => 'boolean',
            'calculated_at' => 'datetime',
        ];
    }

    public function period()
    {
        return $this->belongsTo(AhpPeriod::class, 'ahp_period_id');
    }

    public function calculator()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }
}
