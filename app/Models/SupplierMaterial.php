<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'material_id',
        'specification',
        'unit_price',
        'min_order',
        'stock_capacity',
        'lead_time_days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'min_order' => 'decimal:2',
            'stock_capacity' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
