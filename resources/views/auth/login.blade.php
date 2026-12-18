<x-guest-layout>
    <div class="text-center mb-8">
        <div class="font-serif text-2xl text-neutral-900 dark:text-white mb-2">Welcome Back</div>
        <p class="text-sm text-neutral-500 dark:text-neutral-400">Sign in to continue to your account.</p>
    </div>

    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-neutral-300 dark:border-neutral-700 text-gold-600 focus:ring-gold-500" name="remember">
                <span class="ml-2 text-sm text-neutral-600 dark:text-neutral-400">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gold-600 dark:text-gold-400 border-b border-gold-500" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center">
            {{ __('Log In') }}
        </x-primary-button>
    </form>

    @if (Route::has('register'))
        <p class="mt-8 text-center text-sm text-neutral-500 dark:text-neutral-400">
            New to Luxe Marketplace?
            <a href="{{ route('register') }}" class="text-gold-600 dark:text-gold-400 border-b border-gold-500">Create an account</a>
        </p>
    @endif
</x-guest-layout>
