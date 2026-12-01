<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierAssessment extends Model
{
    protected $fillable = [
        'order_id',
        'supplier_id',
        'criteria_id',
        'raw_value',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'raw_value' => 'decimal:2',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class, 'criteria_id');
    }
}
