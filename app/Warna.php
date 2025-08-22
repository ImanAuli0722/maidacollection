<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Warna extends Model
{
    protected $table = 'warnas';
    
    public function products() {
        return $this->hasMany('App\Product');
    }
}
