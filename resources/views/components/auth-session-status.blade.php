@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-lg bg-[#E6F3D6] border border-[#6B8E23] px-4 py-3 font-medium text-sm text-[#314F05] dark:text-green-400']) }}>
        {{ $status }}
    </div>
@endif
