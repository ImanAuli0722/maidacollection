<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductTagRoll extends Model
{
    protected $table = 'product_tag_roll';
    protected $fillable=['id','product_tag_id','roll_ke','qty','st_keluar','order_no'];

    public function productTag()
    {
        return $this->belongsTo(ProductTag::class, 'product_tag_id', 'id');
    }
}
