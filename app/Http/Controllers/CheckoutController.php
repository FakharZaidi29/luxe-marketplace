<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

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

        return view('checkout.index', compact('items', 'total', 'coupon', 'discount', 'grandTotal'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:30',
            'address' => 'required|string',
            'city' => 'nullable|string|max:100',
            'payment_method' => 'required|in:cod,card',
            'card_number' => 'required_if:payment_method,card',
            'card_expiry' => 'required_if:payment_method,card',
            'card_cvv' => 'required_if:payment_method,card',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $couponCode = Session::get('coupon_code');

        $order = DB::transaction(function () use ($request, $cart, $couponCode) {
            $total = 0;
            $lineItems = [];

            foreach ($cart as $productId => $qty) {
                $product = Product::find($productId);
                if (!$product) continue;
                $subtotal = $product->price * $qty;
                $total += $subtotal;
                $lineItems[] = [
                    'product_id' => $product->id,
                    'seller_id' => $product->seller_id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                ];
            }

            $discount = 0;
            $coupon = null;

            if ($couponCode) {
                $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($couponCode)])->lockForUpdate()->first();
                if ($coupon && $coupon->isValidFor($total)) {
                    $discount = $coupon->discountFor($total);
                } else {
                    $coupon = null;
                }
            }

            $grandTotal = max(0, $total - $discount);

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'LX'.strtoupper(Str::random(8)),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'subtotal' => $total,
                'discount_amount' => $discount,
                'coupon_code' => $coupon->code ?? null,
                'total' => $grandTotal,
            ]);

            foreach ($lineItems as $item) {
                $order->items()->create($item);
            }

            if ($coupon) {
                $coupon->increment('used_count');
            }

            return $order;
        });

        Session::forget(['cart', 'coupon_code']);

        // Order confirmation email removed: sending it synchronously here was
        // blocking checkout for up to a minute whenever outbound SMTP was
        // slow/unreachable (e.g. the host's SMTP ports being blocked), even
        // though it was wrapped in try/catch — the delay happened before the
        // exception was ever thrown. Checkout should never wait on mail.

        return redirect()->route('checkout.success', $order->id);
    }

    public function success(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);
        return view('checkout.success', compact('order'));
    }

    public function history()
    {
        $orders = Auth::user()->orders()->with('items')->latest()->get();
        return view('orders.history', compact('orders'));
    }

    public function invoice(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);
        $order->load('items');

        return view('orders.invoice', compact('order'));
    }

    public function cancel(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        // Buyers can only cancel while the order is still pending — once a
        // seller/admin has moved it past that (processing/shipped/etc.) it's
        // too late to cancel from here.
        abort_if($order->status !== 'pending', 422, 'This order can no longer be cancelled.');

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Your order has been cancelled.');
    }
}