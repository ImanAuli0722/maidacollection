<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $fillable = ['user_id','order_no', 'billing_email', 'billing_name', 'billing_address', 'billing_city',
                            'billing_province', 'billing_postalcode', 'billing_phone', 'billing_name_on_card',
                            'billing_discount', 'billing_discount_code', 'billing_subtotal','tax_rate', 'billing_tax',
                            'billing_total', 'error'];

    public function user() {
        return $this->belongsTo('App\User');
    }

    public function orderProducts() {
        // adding another field on the collection when accessing the order's products
         return $this->hasMany(OrderProduct::class);
    }
}
