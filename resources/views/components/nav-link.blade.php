@props(['active'])

@php
    $classes = ($active ?? false)
                ? 'inline-flex items-center px-1 pt-0 border-b-2 border-[#01cbe1] text-base font-medium leading-5 text-gray-900 focus:outline-none focus:border-[#01cbe1] transition duration-150 ease-in-out '
                : 'inline-flex items-center px-1 pt-0 border-b-2 border-transparent text-base font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-[#01cbe1] focus:outline-none focus:text-gray-700 focus:border-[#01cbe1] transition duration-150 ease-in-out ';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
