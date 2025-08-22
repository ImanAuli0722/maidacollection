<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SettingGreige extends Model
{
    protected $table = 'settinggreiges';
    
    public function products() {
        return $this->hasMany('App\Product');
    }
}
