<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#6B8E23] to-[#8FBC8F] border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:shadow-lg hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#6B8E23] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
