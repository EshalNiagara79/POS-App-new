<x-guest-layout>
    <!-- Header -->
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-[#314F05]">Masuk ke Akun Anda</h1>
        <p class="mt-2 text-sm text-gray-600">Kelola inventori dan penjualan Anda dengan mudah</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="your@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-2 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#6B8E23] shadow-sm focus:ring-[#6B8E23]" name="remember">
            <label for="remember_me" class="ms-2 text-sm text-gray-700">
                Ingat saya
            </label>
        </div>

        <!-- Actions -->
        <div class="flex flex-col gap-3">
            <x-primary-button class="w-full justify-center">
                Masuk
            </x-primary-button>

            <div class="flex flex-col gap-2 text-center text-sm">
                @if (Route::has('password.request'))
                    <a class="text-[#6B8E23] hover:text-[#8FBC8F] font-medium" href="{{ route('password.request') }}">
                        Lupa Password Anda?
                    </a>
                @endif

                <p class="text-gray-600">
                    Belum punya akun?
                    <a class="font-semibold text-[#6B8E23] hover:text-[#8FBC8F]" href="{{ route('register') }}">
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>
    </form>
</x-guest-layout>
