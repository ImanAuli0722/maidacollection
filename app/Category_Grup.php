<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category_Grup extends Model
{
  protected $table = 'category_grup';
   protected $fillable = ['id','namagrup'];
  public function category() {
        return $this->hasMany(Category::class, 'category_grup_id');
    }
}
