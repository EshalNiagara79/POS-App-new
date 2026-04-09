@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#E0E0E0] dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-[#6B8E23] dark:focus:border-[#8FBC8F] focus:ring-[#6B8E23] dark:focus:ring-[#8FBC8F] rounded-lg shadow-sm transition-colors duration-150']) }}>
