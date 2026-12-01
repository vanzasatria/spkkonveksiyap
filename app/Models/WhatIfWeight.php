<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatIfWeight extends Model
{
    protected $fillable = [
        'simulation_id',
        'criteria_id',
        'simulated_weight',
    ];

    protected function casts(): array
    {
        return [
            'simulated_weight' => 'decimal:6',
        ];
    }

    public function simulation()
    {
        return $this->belongsTo(WhatIfSimulation::class, 'simulation_id');
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class, 'criteria_id');
    }
}
