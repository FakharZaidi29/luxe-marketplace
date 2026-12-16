@extends('layouts.shop')
@section('title', 'Checkout')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> /
    <a href="{{ route('cart.index') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Cart</a> / Checkout
@endsection

@section('content')
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <form action="{{ route('checkout.store') }}" method="POST" class="md:col-span-2 bg-[#faf8f5] dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-8 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                       class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                       class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Shipping Address</label>
                <textarea name="address" required class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Payment Method</label>

                <label class="flex items-center gap-2 mb-2">
                    <input type="radio" name="payment_method" value="cod" checked onclick="togglePayment(false)">
                    Cash on Delivery
                </label>
                <label class="flex items-center gap-2 mb-3">
                    <input type="radio" name="payment_method" value="card" onclick="togglePayment(true)">
                    Credit / Debit Card
                </label>

                <div id="card-fields" class="hidden space-y-3 border border-neutral-300 dark:border-neutral-700 p-4 bg-neutral-50 dark:bg-neutral-950">
                    <p class="text-xs text-gray-400 dark:text-gray-500">Demo payment form — no real charge is made.</p>
                    <div>
                        <label class="block text-sm font-medium mb-1">Card Number</label>
                        <input type="text" name="card_number" placeholder="4242 4242 4242 4242" maxlength="19"
                               class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Expiry</label>
                            <input type="text" name="card_expiry" placeholder="MM/YY" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">CVV</label>
                            <input type="text" name="card_cvv" placeholder="123" maxlength="4" class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full text-white py-3 rounded-none font-semibold bg-neutral-900 dark:bg-white dark:text-neutral-900 hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors tracking-widest uppercase">
                Place Order
            </button>
        </form>

        <div class="bg-[#faf8f5] dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 p-8 h-fit">
            <h2 class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-5">Order Summary</h2>
            @foreach ($items as $row)
                <div class="flex justify-between text-sm mb-2">
                    <span>{{ $row['product']->name }} × {{ $row['qty'] }}</span>
                    <span>${{ number_format($row['subtotal'], 2) }}</span>
                </div>
            @endforeach
            <div class="border-t border-neutral-300 dark:border-neutral-700 mt-4 pt-4 flex justify-between font-serif text-lg">
                <span>Total</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>
        </div>
    </div>

    <script>
        function togglePayment(show) {
            document.getElementById('card-fields').classList.toggle('hidden', !show);
        }
    </script>
@endsection
