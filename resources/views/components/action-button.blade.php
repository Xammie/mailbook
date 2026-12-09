@php
    /**
     * @bladestan-signature
     *
     * @var string $href
     * @var string $label
     * @var string $description
     */
@endphp
@props(['href', 'label', 'description'])

<div class="flex items-center py-2">
    <a
        href="{{ $href }}"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#475569] px-4 py-2 text-sm font-semibold text-white transition-colors duration-100 hover:bg-[#64748b] active:bg-[#3b4a5e]"
        aria-label="{{ $description }}"
        title="{{ $description }}"
    >
        {{ $slot }} {{ $label }}
    </a>
</div>
