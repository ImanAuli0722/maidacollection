<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSetting extends Model
{
    use HasFactory;
        protected $table = 'product_setting';
    
  public function products()
{
    return $this->hasMany(Product::class, 'product_setting_id');
}
  
}
