<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['rice_product_id', 'quantity', 'total_amount'];

    
    public function riceProduct()
    {
        return $this->belongsTo(RiceProduct::class);
    }
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
