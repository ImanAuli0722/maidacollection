<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use App\Category;
use App\ProductSetting;
use App\Tag;
use App\ProductTagRoll;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    

  public function index(Request $request) {
        $category_id = $request->query('category_id');
        $namasetting = $request->query('namasetting');

        // ambil produk
        $products = Product::with(['productSetting', 'category']);

        if ($category_id) {
            $products->where('category_id', $category_id);
        }

        if ($namasetting) {
            $products->whereHas('productSetting', function($query) use ($namasetting) {
                $query->where('namasetting', $namasetting);
            });
        }

        $products = $products->get();

        // ambil kategori untuk judul
        $category = $category_id ? Category::find($category_id) : null;

        // dropdown setting
        $productSettings = ProductSetting::all();

        // ambil stok per product dari view
        $stokPerWarna = DB::table('v_stok_product_perwarna')
            ->select('product_id', 'setting_name', 'warna', 'qty_stok')
            ->where('qty_stok', '>', 0)
            ->get()
            ->groupBy('product_id'); 
            // supaya mudah diakses dari blade

        return view('shop', compact('products', 'category', 'productSettings', 'namasetting', 'stokPerWarna'));
    }

    public function show($slug) {
        $product = Product::withTags($slug);
        // dd($product->tags);
        $images = json_decode($product->images);
        $mightLike = Product::where('slug', '!=', $product->slug)->mightAlsoLike()->get();
        $stockLevel = getStockLevel($product->quantity);
        return view('product')->with([
            'product' => $product,
            'mightLike' => $mightLike,
            'images' => $images,
            'stockLevel' => $stockLevel
        ]);
    }

    public function search($query) {
        if(strlen($query) < 3) return back()->with('error', 'minimum query length is 3');
        $products = Product::search($query)->paginate(10);
        return view('search')->with(['products' => $products, 'query' => $query]);
    }
    
     public function byProductTag($productTagId)
    {
     $rolls = ProductTagRoll::where('product_tag_id', $productTagId)->orderBy('roll_ke')
     ->get(['id','roll_ke', 'qty', 'st_keluar']);

             if ($rolls->isEmpty()) {
                return response()->json([
                    'message' => 'Tidak ada data roll untuk tag ini'
                ], 200); // tetap 200 OK
            }

        return response()->json([
        'status' => 'ok',
        'data' => $rolls
          ]);
    }

}
