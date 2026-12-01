<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'customer_name',
        'material_id',
        'quantity',
        'unit',
        'specification',
        'deadline',
        'status',
        'is_simulation',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'deadline' => 'date',
            'is_simulation' => 'boolean',
        ];
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function assessments()
    {
        return $this->hasMany(SupplierAssessment::class);
    }

    public function calculationResults()
    {
        return $this->hasMany(CalculationResult::class);
    }

    public function latestCalculation()
    {
        return $this->hasOne(CalculationResult::class)->latestOfMany();
    }

    public function whatIfSimulations()
    {
        return $this->hasMany(WhatIfSimulation::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
