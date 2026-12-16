<?php

namespace App\Http\Controllers;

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

        return view('checkout.index', compact('items', 'total'));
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

        $order = DB::transaction(function () use ($request, $cart) {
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
                'total' => $total,
            ]);

            foreach ($lineItems as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        Session::forget('cart');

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
}