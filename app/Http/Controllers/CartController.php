<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use App\ProductTagRoll;
use Cart;

class CartController extends Controller
{

    public function index() {
        $mightLike = Product::mightAlsoLike()->get();
        return view('cart')->with('mightLike', $mightLike);
    }

    public function store(Request $request)
{
    session()->forget('coupon');

    $duplicates = Cart::instance('default')->search(function($cartItem, $rowId) use ($request) {
        return $cartItem->id == $request->id;
    });

    $duplicatesLater = Cart::instance('saveForLater')->search(function($cartItem, $rowId) use ($request) {
        return $cartItem->id == $request->id;
    });

    if ($duplicates->isNotEmpty()) {
        session()->flash('success', 'Item is already in your cart');
        return redirect()->route('cart.index');
    } elseif ($duplicatesLater->isNotEmpty()) {
        Cart::instance('saveForLater')->remove($duplicatesLater->first()->rowId);
    }



           // Simpan roll_ids ke options
     $rollIds = $request->filled('roll_ids') 
                        ? (is_array($request->roll_ids) ? $request->roll_ids : json_decode($request->roll_ids, true)) 
                        : [];
   $rollQtys = $request->filled('roll_qty') 
    ? (is_array($request->roll_qty) ? $request->roll_qty : json_decode($request->roll_qty, true))
    : [];

$productTagId = $request->filled('productTagId') 
    ? (int) $request->productTagId 
    : null;

         $totalQtyAlls = $request->filled('totalQtyAll') 
    ? (is_array($request->totalQtyAll) ? $request->totalQtyAll : json_decode($request->totalQtyAll, true))
    : [];
    
    

    Cart::instance('default')->add([
        'id' => $request->id,
        'name' => $request->name,
        'qty' => $request->totalQty,
        'price' => $request->price,
        'weight'  => 0,
        'options' => [
            'roll_ids' => $rollIds,
            'roll_product_tag_ids'=>$productTagId,
            'roll_qty' => $rollQtys,
            'totalQtyAll' => $totalQtyAlls
        ]
    ])->associate('App\Product');


   //     Cart::instance('default')->add($request->id, $request->name, 1, $request->price)
     //   ->associate('App\Product');
    // Update roll di DB
  //  if ($request->filled('roll_ids')) {
//        $rollIds = json_decode($request->roll_ids, true);
//       if (is_array($rollIds) && count($rollIds) > 0) {
//            $updated= \App\ProductTagRoll::whereIn('id', $rollIds)->update(['st_keluar' => 1]);
//             if ($updated > 0) {
//            session()->flash('success', "Berhasil menandai {$updated} roll sebagai keluar");
//            } else {
//                session()->flash('error', 'Tidak ada data roll yang diperbarui');
//            }
//        }
//    }

    session()->flash('success', 'Product added to the cart');
    return redirect()->route('cart.index');
}

    public function update($id) {
        session()->forget('coupon');
        if(request()->productQuantity >= request()->quantity) {
            Cart::instance('default')->update($id, request()->quantity);
            session()->flash('success', 'quantity updated successfully!');
            return response()->json(['success' => ''], 200);
        }
        session()->flash('error', 'not enough products');
        return response()->json(['error' => ''], 405);
    }

    public function destroy($id, $cart) {
        if($cart == 'default')
        Cart::instance('default')->remove($id);
        else if($cart = 'saveForLater')
        Cart::instance('saveForLater')->remove($id);
        session()->flash('success', 'item has been removed');
        return back();
    }

    public function saveLater($id) {
        session()->forget('coupon');
        $item = Cart::get($id);
        Cart::remove($id);
        $duplicates = Cart::instance('saveForLater')->search(function($cartItem, $rowId) use ($id) {
            return $rowId == $id;
        });
        if($duplicates->isNotEmpty()) {
            session()->flash('success', 'Item is already saved for later');
            return redirect()->route('cart.index');
        }
        Cart::instance('saveForLater')->add($item->id, $item->name, 1, $item->price)->associate('App\Product');
        session()->flash('success', 'Item has been saved for later');
        return redirect()->route('cart.index');
    }

    public function addToCart($id) {
        session()->forget('coupon');
        $item = Cart::instance('saveForLater')->get($id);
        Cart::instance('saveForLater')->remove($id);
        $exist = Cart::instance('default')->search(function($cartItem, $rowId) use($item) {
            return $cartItem->id == $item->id;
        });
        if($exist->isNotEmpty()) {
            session()->flash('success', 'Item is already in the cart');
            return redirect()->route('cart.index');
        }
        Cart::instance('default')->add($item->id, $item->name, 1, $item->price)->associate('App\Product');
        session()->flash('success', 'item added to the cart');
        return redirect()->route('cart.index');
    }

}
