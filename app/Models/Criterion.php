<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    use HasFactory;

    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'name',
        'definition',
        'attribute',
        'scale_min',
        'scale_max',
        'unit',
        'sort_order',
    ];

    public function ahpWeights()
    {
        return $this->hasMany(AhpWeight::class, 'criteria_id');
    }

    public function assessments()
    {
        return $this->hasMany(SupplierAssessment::class, 'criteria_id');
    }
}
