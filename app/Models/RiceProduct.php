<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiceProduct extends Model
{
    
    protected $fillable = [
        'name', 
        'price_per_kg', 
        'stock_quantity', 
        'description'
    ];
}