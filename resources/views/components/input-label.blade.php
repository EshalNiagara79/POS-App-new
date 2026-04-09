@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-[#314F05] dark:text-gray-300']) }}>
    {{ $value ?? $slot }}
</label>
