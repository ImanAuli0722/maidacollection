<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    protected $table = 'order_product';
    protected $fillable = ['product_tag_id', 'order_id', 'quantity','price'];
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function productTag()
    {
        return $this->belongsTo(ProductTag::class);
    }
}
