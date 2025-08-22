<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CheckoutRequest;
use Cart;
use App\Order;
use App\OrderProduct;
use Cartalyst\Stripe\Stripe;
use Mail;
use App\Mail\OrderPlaced;
use App\Product;
use App\ProductTag;
use App\ProductTagRoll;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CheckoutController extends Controller
{


    public function index()
    {
        if (Cart::instance('default')->count() > 0) {
            $subtotal = Cart::instance('default')->subtotal() ?? 0;
            $discount = session('coupon')['discount'] ?? 0;
            $newSubtotal = $subtotal - $discount > 0 ? $subtotal - $discount : 0;
            $tax = $newSubtotal * (config('cart.tax') / 100);
            $total = $tax + $newSubtotal;
            return view('checkout')->with([
                'subtotal' => $subtotal,
                'discount' => $discount,
                'newSubtotal' => $newSubtotal,
                'total' => $total,
                'tax' => $tax
            ]);
        }
        return redirect()->route('cart.index')->withError('You have nothing in your cart , please add some products first');
    }

    public function store(CheckoutRequest $request)
    {
        if ($this->productsRollAreNoLongerAvailable()) {
            return back()->withError('Sorry, one of the items on your cart is no longer available');
        }
        $contents = Cart::instance('default')->content()->map(function ($item) {
            return $item->model->slug . ', ' . $item->qty;
        })->values()->toJson();

        try {
            // $stripe = Stripe::make('api_key');
            // $charge = $stripe->charges()->create([
            //     'amount' => Cart::instance('default')->total(),
            //     'currency' => 'USD',
            //     'source' => $request->stripeToken,
            //     'description' => 'Order',
            //     'receipt_email' => $request->email,
            //     'metadata' => [
            //         'contents' => $contents,
            //         'quantity' => Cart::instance('default')->count(),
            //         'discount' => session()->has('coupon') ? collect(session('coupon')->toJson) : null,
            //     ],
            // ]);

            $order = $this->insertIntoOrdersTable($request, null);

            // SUCCESSFUL
           
            // Mail::to('me@me.com')->send(new OrderPlaced($order));
            Cart::instance('default')->destroy();
            session()->forget('coupon');
            return redirect()->route('welcome')->with('success', 'Your order is completed successfully!');
        } catch (Exception $e) {
            $this->insertIntoOrdersTable($request, $e->getMessage());
            return back()->withError('Error ' . $e->getMessage());
        }
    }

    private function getNumbers()
    {
        $tax = config('cart.tax') / 100;
        $tax_rate = config('cart.tax');
        $discount = session()->get('coupon')['discount'] ?? 0;
        $code = session()->get('coupon')['code'] ?? null;
        $newSubtotal = Cart::instance('default')->subtotal() - $discount;
        if ($newSubtotal < 0) {
            $newSubtotal = 0;
        }
        $newTax = $newSubtotal * $tax;
        $newTotal = $newSubtotal + $newTax;
        return collect([
            'tax_rate' => $tax_rate,
            'tax' => $tax,
            'discount' => $discount,
            'code' => $code,
            'newSubtotal' => $newSubtotal,
            'newTax' => $newTax,
            'newTotal' => $newTotal
        ]);
    }

    private function insertIntoOrdersTable($request, $error)
    {
         $year = date('y');

// ambil order terakhir berdasarkan nomor urut di substring order_no
            $lastOrder = Order::selectRaw("SUBSTRING(order_no, 7, 6) as seq, order_no")
                ->whereYear('created_at', date('Y'))
                ->orderByRaw("CAST(SUBSTRING(order_no, 7, 6) AS UNSIGNED) DESC")
                ->first();

            if ($lastOrder) {
                $lastSequence = (int) $lastOrder->seq;
                $newSequence  = str_pad($lastSequence + 1, 6, '0', STR_PAD_LEFT);
            } else {
                $newSequence = '000001';
            }

            $orderNo = 'ORD' . $year . '-' . $newSequence;

        $order = Order::create([
            'user_id' => auth()->user() ? auth()->user()->id : null,
            'order_no'=>$orderNo,
            'billing_email' => $request->email,
            'billing_name' => $request->name,
            'billing_address' => $request->address,
            'billing_city' => $request->city,
            'billing_province' => $request->province,
            'billing_postalcode' => $request->postal_code,
            'billing_phone' => $request->phone,
            'billing_name_on_card' => $request->name_on_card,
            'billing_discount' => $this->getNumbers()->get('discount'),
            'tax-rate'=> $this->getNumbers()->get('tax_rate'),
            'billing_discount_code' => $this->getNumbers()->get('code'),
            'billing_subtotal' => $this->getNumbers()->get('newSubtotal'),
            'billing_tax' => $this->getNumbers()->get('newTax'),
            'billing_total' => $this->getNumbers()->get('newTotal'),
            'error' => $error
        ]);

      foreach (Cart::instance('default')->content() as $item) {
    // simpan order product
            OrderProduct::create([
                'product_tag_id' => $item->options->roll_product_tag_ids,
                'order_id' => $order->id,
                'quantity' => $item->qty,
                'price' => $item->price
            ]);

            // update roll sesuai order

                foreach ($item->options->roll_ids as $index => $rollId) {
                    ProductTagRoll::updateOrInsert(
                        [
                            'id' => $rollId,
                        ],
                        [
                            'order_id' => $order->id
                        ]
                    );
                }
            
        }

        // return $order;
        return redirect()->route('welcome')->with([
                'success' => 'Your order is completed successfully!',
                'order_id' => $order->id
            ]);
    }

    
    private function productsAreNoLongerAvailable()
    {
        foreach (Cart::instance('default')->content() as $item) {
            $product = Product::find($item->model->id);
            if ($product->quantity < $item->qty) {
                return true;
            }
        }
        return false;
    }

    private function productsRollAreNoLongerAvailable()
{
    foreach (Cart::instance('default')->content() as $item) {
        // Ambil roll_ids yang dipilih user dari cart options
        $rollIds = $item->options->roll_ids ?? [];

        if (!empty($rollIds)) {
            $rolls = ProductTagRoll::whereIn('id', $rollIds)->get();

            foreach ($rolls as $roll) {
                // Kalau roll sudah ada id_order (atau sudah keluar), berarti tidak tersedia
                if (!is_null($roll->order_no)) {
                    return true;
                }
            }
        }
    }
    return false;
}

public function exportOrderReport($id)
{
    $order = Order::with('orderProducts.productTag.product')->findOrFail($id);

    $pdf = Pdf::loadView('reports.order', compact('order'))
              ->setPaper('A4', 'portrait');

    return $pdf->download("PO-{$order->order_no}.pdf");
}
}
