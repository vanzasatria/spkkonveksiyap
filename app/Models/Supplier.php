<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'address',
        'city',
        'province',
        'phone',
        'email',
        'contact_person',
        'status',
        'verification_status',
        'notes',
        'is_simulation',
    ];

    protected function casts(): array
    {
        return [
            'is_simulation' => 'boolean',
        ];
    }

    public function supplierMaterials()
    {
        return $this->hasMany(SupplierMaterial::class);
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'supplier_materials')
            ->withPivot(['specification', 'unit_price', 'min_order', 'stock_capacity', 'lead_time_days', 'is_active'])
            ->withTimestamps();
    }

    public function assessments()
    {
        return $this->hasMany(SupplierAssessment::class);
    }

    public function rankings()
    {
        return $this->hasMany(SupplierRanking::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['aktual', 'kandidat']);
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'terverifikasi');
    }
}
