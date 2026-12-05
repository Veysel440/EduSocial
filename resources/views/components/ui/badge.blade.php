@props(['tone' => 'neutral', 'icon' => null])
@php
$tones = [
    'neutral' => 'bg-surface-sunk text-muted',
    'brand' => 'bg-brand-soft text-ink',
    'highlight' => 'bg-highlight text-highlight-ink',
    'danger' => 'bg-danger-soft text-danger',
    'outline' => 'border border-line text-muted',
];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[12px] font-semibold leading-5 '.($tones[$tone] ?? $tones['neutral'])]) }}>
    @if ($icon)<x-ui.icon :name="$icon" :size="13" />@endif{{ $slot }}
</span>
