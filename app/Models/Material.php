<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'definition',
        'unit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function supplierMaterials()
    {
        return $this->hasMany(SupplierMaterial::class);
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'supplier_materials')
            ->withPivot(['specification', 'unit_price', 'min_order', 'stock_capacity', 'lead_time_days', 'is_active'])
            ->withTimestamps();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
