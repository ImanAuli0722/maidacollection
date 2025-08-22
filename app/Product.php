<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Nicolaslopezj\Searchable\SearchableTrait;
// use Laravel\Scout\Searchable;

class Product extends Model
{
    use SearchableTrait;

    protected $searchable = [
        // column with priorities
        'columns' => [
            'products.name' => 6,
            'products.details' => 3,
            'products.description' => 2,
        ],
    ];

    protected $guarded = [];

    public function scopeMightAlsoLike($query) {
        return $query->inRandomOrder()->take(3);
    }

    public function category() {
        return $this->belongsTo('App\Category');
    }

    public function tags() {
      return $this->belongsToMany(Tag::class, 'product_tag', 'product_id', 'tag_id')
                ->using(ProductTag::class)
                ->withPivot('id','image'); 

    }

      public static function withTags($slug)
    {
        $product = self::with(['tags' => function($query) {
        $query->withPivot('id', 'image'); // pastikan image ikut di-load
            }])->where('slug', $slug)->firstOrFail();

        return $product;
    }

    public function warna() {
        return $this->belongsTo('App\Warna');
    }

    public function productSetting()
    {
        return $this->belongsTo(ProductSetting::class, 'product_setting_id','id');
    }

    public function toSearchableArray() {
        $array = $this->toArray();
        $extraFields = [
            'category' => $this->category->name,
            'warnas'=>$this->warnas->warna
        ];
        return array_merge($array, $extraFields);
    }
}
