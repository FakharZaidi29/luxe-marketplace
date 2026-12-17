<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CouponController extends Controller
{
    protected function cartSubtotal(): float
    {
        $cart = Session::get('cart', []);
        $subtotal = 0;

        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal += $product->price * $qty;
            }
        }

        return $subtotal;
    }

    public function apply(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($request->code)])->first();

        if (!$coupon) {
            return back()->with('error', 'That coupon code is not valid.');
        }

        $subtotal = $this->cartSubtotal();

        if (!$coupon->isValidFor($subtotal)) {
            return back()->with('error', 'This coupon can\'t be applied to your cart (expired, used up, or minimum order not met).');
        }

        Session::put('coupon_code', $coupon->code);

        return back()->with('success', 'Coupon "'.$coupon->code.'" applied!');
    }

    public function remove()
    {
        Session::forget('coupon_code');

        return back()->with('success', 'Coupon removed.');
    }
}
