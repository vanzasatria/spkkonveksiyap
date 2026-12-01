<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatIfResult extends Model
{
    protected $fillable = [
        'simulation_id',
        'supplier_id',
        'original_score',
        'simulated_score',
        'original_rank',
        'simulated_rank',
        'rank_change',
    ];

    protected function casts(): array
    {
        return [
            'original_score' => 'decimal:6',
            'simulated_score' => 'decimal:6',
        ];
    }

    public function simulation()
    {
        return $this->belongsTo(WhatIfSimulation::class, 'simulation_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
