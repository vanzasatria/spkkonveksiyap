<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatIfSimulation extends Model
{
    protected $fillable = [
        'order_id',
        'name',
        'scenario_type',
        'base_ahp_period_id',
        'is_saved',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_saved' => 'boolean',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function basePeriod()
    {
        return $this->belongsTo(AhpPeriod::class, 'base_ahp_period_id');
    }

    public function weights()
    {
        return $this->hasMany(WhatIfWeight::class, 'simulation_id');
    }

    public function results()
    {
        return $this->hasMany(WhatIfResult::class, 'simulation_id')->orderBy('simulated_rank');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
