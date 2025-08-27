<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'cod', 
        'model', 
        'observation', 
        'brand_id'
    ];

    // Um veículo pertence a uma marca
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
