<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if (!$product) continue;
            $subtotal = $product->price * $qty;
            $total += $subtotal;
            $items[] = ['product' => $product, 'qty' => $qty, 'subtotal' => $subtotal];
        }

        $coupon = null;
        $discount = 0;
        $couponCode = Session::get('coupon_code');

        if ($couponCode) {
            $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($couponCode)])->first();
            if ($coupon && $coupon->isValidFor($total)) {
                $discount = $coupon->discountFor($total);
            } else {
                Session::forget('coupon_code');
                $coupon = null;
            }
        }

        $grandTotal = max(0, $total - $discount);

        return view('cart.index', compact('items', 'total', 'coupon', 'discount', 'grandTotal'));
    }

    public function add(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        $cart = Session::get('cart', []);
        $id = $request->product_id;
        $cart[$id] = ($cart[$id] ?? 0) + ($request->qty ?? 1);
        Session::put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'count' => array_sum($cart)]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', 'Added to cart.');
    }

    public function update(Request $request)
    {
        $cart = Session::get('cart', []);
        $id = $request->product_id;
        $qty = max(0, (int) $request->qty);

        if ($qty === 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $qty;
        }

        Session::put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'count' => array_sum($cart)]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $cart = Session::get('cart', []);
        unset($cart[$request->product_id]);
        Session::put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'count' => array_sum($cart)]);
        }

        return back()->with('success', 'Item removed.');
    }
}
