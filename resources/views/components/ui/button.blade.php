@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null, 'type' => 'submit'])
@php
$base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-[var(--radius-control)] transition-[background-color,box-shadow,transform,color] duration-150 active:translate-y-px disabled:opacity-55 disabled:pointer-events-none select-none whitespace-nowrap';
$sizes = [
    'sm' => 'h-9 px-3.5 text-[13.5px]',
    'md' => 'h-11 px-5 text-[14.5px]',
    'lg' => 'h-12 px-6 text-[15.5px]',
    'icon' => 'h-10 w-10 text-[14px]',
];
$variants = [
    'primary' => 'bg-brand text-brand-ink shadow-[inset_0_-2px_0_rgb(0_0_0/0.18)] hover:brightness-110',
    'secondary' => 'bg-surface text-ink border border-line-strong hover:bg-surface-sunk',
    'ghost' => 'text-ink hover:bg-brand-soft',
    'highlight' => 'bg-highlight text-highlight-ink shadow-[inset_0_-2px_0_rgb(0_0_0/0.12)] hover:brightness-105',
    'danger' => 'bg-danger text-white hover:brightness-110 dark:text-canvas',
    'danger-ghost' => 'text-danger hover:bg-danger-soft',
];
$classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-ui.icon :name="$icon" :size="18" />@endif{{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-ui.icon :name="$icon" :size="18" />@endif{{ $slot }}
    </button>
@endif
