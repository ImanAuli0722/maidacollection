<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductTag extends Pivot
{
    protected $table = 'product_tag';
    protected $fillable = ['product_id', 'tag_id','image'];

     public function rolls()
    {
        return $this->hasMany(ProductTagRoll::class, 'product_tag_id', 'id');
    }
      public function product()
    {
        return $this->belongsTo(Product::class,'product_id', 'id');
    }
       public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
}
