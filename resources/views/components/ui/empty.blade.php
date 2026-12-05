@props(['title', 'icon' => 'notebook', 'note' => null])
<div {{ $attributes->merge(['class' => 'graph-paper relative overflow-hidden rounded-[var(--radius-card)] border border-dashed border-line px-6 py-12 text-center']) }}>
    <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-surface text-muted ring-1 ring-rule">
        <x-ui.icon :name="$icon" :size="22" />
    </div>
    <h3 class="font-display mt-4 text-xl font-semibold text-ink">{{ $title }}</h3>
    <div class="mx-auto mt-1.5 max-w-sm text-[14.5px] text-muted">{{ $slot }}</div>
    @if ($note)
        <p class="font-display mt-4 text-[17px] italic text-brand dark:text-highlight">{{ $note }}</p>
    @endif
    @isset($actions)<div class="mt-5 flex justify-center gap-2">{{ $actions }}</div>@endisset
</div>
