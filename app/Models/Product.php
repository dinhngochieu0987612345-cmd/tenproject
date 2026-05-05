<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $table = 'products';
    
    // allow mass assignment
    protected $guarded = [];

    public function product_type() {
        return $this->belongsTo(ProductType::class, 'id_type', 'id');
    }
}
