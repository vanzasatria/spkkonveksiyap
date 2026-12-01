<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AhpPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'period_month',
        'period_year',
        'is_active',
        'is_simulation',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_simulation' => 'boolean',
        ];
    }

    public function comparisons()
    {
        return $this->hasMany(AhpComparison::class);
    }

    public function weights()
    {
        return $this->hasMany(AhpWeight::class);
    }

    public function result()
    {
        return $this->hasOne(AhpResult::class);
    }

    public function calculationResults()
    {
        return $this->hasMany(CalculationResult::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
