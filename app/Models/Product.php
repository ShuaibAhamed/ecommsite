<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'product_name',
        'product_price',
        'product_stock',
        'product_image',
        'product_video',
        'quantity',
        'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
