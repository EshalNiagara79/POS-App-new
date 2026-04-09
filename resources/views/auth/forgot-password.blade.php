<x-guest-layout>
    <!-- Header -->
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-[#314F05]">Lupa Password?</h1>
        <p class="mt-2 text-sm text-gray-600">Tidak apa-apa, kami akan membantu Anda mengatur ulang password</p>
    </div>

    <div class="mb-4 text-sm text-gray-700 bg-[#EFF8E5] rounded-lg p-3 border border-[#D3E8B8]">
        Masukkan email Anda dan kami akan mengirimkan tautan untuk mereset password.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="your@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full justify-center">
            Kirim Link Reset Password
        </x-primary-button>
    </form>
</x-guest-layout>
