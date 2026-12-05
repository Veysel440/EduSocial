@props(['type'])
@php
$tone = match ($type) {
    \App\Enums\PostType::Question => 'bg-highlight text-highlight-ink',
    \App\Enums\PostType::Announcement => 'bg-brand-soft text-ink',
    default => 'bg-surface-sunk text-muted',
};
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-md px-1.5 py-0.5 text-[11.5px] font-bold tracking-wide uppercase '.$tone]) }}>
    <x-ui.icon :name="$type->icon()" :size="12" /> {{ $type->label() }}
</span>
