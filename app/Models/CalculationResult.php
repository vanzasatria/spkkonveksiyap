<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculationResult extends Model
{
    protected $fillable = [
        'order_id',
        'ahp_period_id',
        'method',
        'ahp_cr_snapshot',
        'weights_snapshot',
        'is_simulation',
        'calculated_at',
        'calculated_by',
    ];

    protected function casts(): array
    {
        return [
            'ahp_cr_snapshot' => 'decimal:6',
            'weights_snapshot' => 'array',
            'is_simulation' => 'boolean',
            'calculated_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function ahpPeriod()
    {
        return $this->belongsTo(AhpPeriod::class, 'ahp_period_id');
    }

    public function details()
    {
        return $this->hasMany(CalculationDetail::class);
    }

    public function rankings()
    {
        return $this->hasMany(SupplierRanking::class)->orderBy('rank');
    }

    public function recommendation()
    {
        return $this->hasOne(Recommendation::class);
    }

    public function calculator()
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }
}
