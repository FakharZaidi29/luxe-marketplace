<x-guest-layout>
    <div class="text-center mb-8">
        <div class="font-serif text-2xl text-neutral-900 dark:text-white mb-2">Create an Account</div>
        <p class="text-sm text-neutral-500 dark:text-neutral-400">Join Luxe Marketplace to shop or start selling.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm')" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="role" :value="__('I want to')" />
            <select id="role" name="role" required
                class="w-full border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 focus:border-gold-500 focus:ring-gold-500 rounded-sm">
                <option value="buyer">Buy products (Buyer)</option>
                <option value="seller">Sell products (Seller)</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div id="shop_name_wrapper" style="display:none">
            <x-input-label for="shop_name" :value="__('Shop Name')" />
            <x-text-input id="shop_name" type="text" name="shop_name" :value="old('shop_name')" />
            <x-input-error :messages="$errors->get('shop_name')" class="mt-2" />
        </div>

        <script>
            document.getElementById('role').addEventListener('change', function (e) {
                document.getElementById('shop_name_wrapper').style.display =
                    e.target.value === 'seller' ? 'block' : 'none';
            });
        </script>

        <x-primary-button class="w-full justify-center">
            {{ __('Create Account') }}
        </x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-neutral-500 dark:text-neutral-400">
        Already have an account?
        <a href="{{ route('login') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Log in</a>
    </p>
</x-guest-layout>
