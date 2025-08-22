<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category';
    
    public function products() {
        return $this->hasMany('App\Product');
    }
    
     public function category_Grup()
    {
        return $this->belongsTo(Category_Grup::class, 'category_grup_id');
    }
}
