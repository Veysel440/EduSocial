@props(['href', 'icon', 'active' => false, 'badge' => null])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
    {{ $attributes->merge(['class' => 'group relative flex items-center gap-3 rounded-[var(--radius-control)] px-3 py-2.5 text-[15px] font-semibold transition-colors '.($active ? 'bg-surface text-ink shadow-page' : 'text-muted hover:bg-surface/70 hover:text-ink')]) }}>
    @if ($active)<span class="absolute inset-y-2 left-0 w-[3px] rounded-full bg-brand dark:bg-highlight" aria-hidden="true"></span>@endif
    <x-ui.icon :name="$icon" :size="20" />
    <span class="{{ $active ? 'highlight' : '' }}">{{ $slot }}</span>
    @if ($badge)
        <span class="ml-auto rounded-full bg-danger px-1.5 text-[11.5px] leading-5 font-bold text-white dark:text-canvas">{{ $badge }}<span class="sr-only"> okunmamış</span></span>
    @endif
</a>
