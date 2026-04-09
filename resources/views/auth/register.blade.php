<x-guest-layout>
    <!-- Header -->
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-[#314F05]">Daftar Akun Baru</h1>
        <p class="mt-2 text-sm text-gray-600">Mulai kelola bisnis Anda hari ini juga</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" class="block mt-2 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="your@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-2 w-full" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" class="block mt-2 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <!-- Terms Notice -->
        <p class="text-xs text-gray-600 px-3 py-2 bg-[#FFF0F7] rounded-lg border border-[#FFD9DD]">
            Dengan mendaftar, Anda setuju dengan syarat dan ketentuan layanan kami.
        </p>

        <!-- Actions -->
        <div class="flex flex-col gap-3">
            <x-primary-button class="w-full justify-center">
                Daftar
            </x-primary-button>

            <p class="text-center text-sm text-gray-600">
                Sudah punya akun?
                <a class="font-semibold text-[#6B8E23] hover:text-[#8FBC8F]" href="{{ route('login') }}">
                    Masuk di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
