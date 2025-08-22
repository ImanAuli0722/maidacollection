<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use Illuminate\Support\Facades\DB;

class WelcomePageController extends Controller
{
    public function index(Request $request)
    {
        $sliders = ['slider1.jpg', 'slider2.jpg', 'slider3.jpg'];

        // 📂 Ambil kategori grup + stok total
        $category_grup = DB::table('category_grup as cg')
            ->leftJoin('v_stok_product_perwarna as v', 'v.category_grup_id', '=', 'cg.id')
            ->select(
                'cg.id',
                'cg.namagrup',
                DB::raw('COALESCE(SUM(v.qty_stok),0) as total_stok')
            )
            ->groupBy('cg.id','cg.namagrup')
            ->get();

        // 📦 Ambil kategori produk + stok total
        $categoriesQuery = DB::table('category as c')
            ->leftJoin('v_stok_product_perwarna as v', 'v.category_id', '=', 'c.id')
            ->select(
                'c.id',
                'c.name',
                'c.image',
                'c.category_grup_id',
                'v.category_grup_name',
                DB::raw('COALESCE(SUM(v.qty_stok),0) as total_stok')
            )
            ->groupBy('c.id','c.name','c.image','c.category_grup_id','v.category_grup_name');

        if ($request->has('category_grup_id')) {
            $categoriesQuery->where('c.category_grup_id', $request->category_grup_id);
        } else {
            $categoriesQuery->inRandomOrder()->take(6);
        }

           // 🔍 Filter pencarian nama kategori
            if ($request->filled('search')) {
                $search = $request->search;
                $categoriesQuery->where('c.name', 'like', "%{$search}%");
            }
        $categories = $categoriesQuery->get();

        // 🔎 Ambil semua stok per setting (sekali query)
        $settings = DB::table('v_stok_product_perwarna as v')
            ->select('v.category_id','v.setting_id','v.setting_name', DB::raw('SUM(v.qty_stok) as total_stok'))
            ->whereIn('v.category_id', $categories->pluck('id'))
            ->groupBy('v.category_id','v.setting_id','v.setting_name')
            ->havingRaw('SUM(v.qty_stok) > 0')
            ->get()
            ->groupBy('category_id'); // dikelompokkan per kategori

        // 🏷️ Inject hasil ke masing-masing kategori
        foreach ($categories as $cat) {
            $cat->settings = $settings->get($cat->id, collect());
        }

        // 🆕 Produk baru
        $hotProducts = Product::inRandomOrder()->take(3)->get();

        return view('welcome')->with([
            'sliders'       => $sliders,
            'category_grup' => $category_grup,
            'categories'     => $categories,
            'hotProducts'   => $hotProducts
        ]);
    }
}
