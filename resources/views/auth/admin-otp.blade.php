<x-guest-layout>
    <div class="text-center mb-6">
        <div class="font-serif text-2xl text-neutral-900 dark:text-white mb-2">Admin Sign-in Verification</div>
        <p class="text-sm text-neutral-500 dark:text-neutral-400">
            We've sent a 6-digit code to <strong>{{ $pendingEmail }}</strong>. Enter it below to continue to the admin panel.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-emerald-700 dark:text-emerald-400 text-center">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.otp.verify') }}" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 mb-2 text-center">Login Code</label>
            <input type="text" name="code" inputmode="numeric" maxlength="6" autofocus required
                   class="w-full text-center text-2xl tracking-[0.5em] border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 font-mono"
                   placeholder="------">
            @error('code')
                <p class="text-red-500 text-xs mt-2 text-center">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 py-3 text-xs tracking-widest uppercase hover:bg-gold-700 dark:hover:bg-gold-300 transition-colors">
            Verify &amp; Continue
        </button>
    </form>

    <div class="flex items-center justify-between mt-6">
        <form method="POST" action="{{ route('admin.otp.resend') }}">
            @csrf
            <button type="submit" class="text-xs tracking-widest uppercase text-gold-600 dark:text-gold-400 border-b border-gold-500">
                Resend Code
            </button>
        </form>

        <form method="POST" action="{{ route('admin.otp.cancel') }}">
            @csrf
            <button type="submit" class="text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 hover:text-neutral-700 dark:hover:text-neutral-200">
                Cancel
            </button>
        </form>
    </div>
</x-guest-layout>
