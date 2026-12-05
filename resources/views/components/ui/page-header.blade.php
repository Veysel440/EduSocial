@props(['title', 'eyebrow' => null])
<header {{ $attributes->merge(['class' => 'mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-rule pb-5']) }}>
    <div>
        @if ($eyebrow)<p class="eyebrow mb-1.5">{{ $eyebrow }}</p>@endif
        <h1 class="font-display text-[2rem] leading-[1.1] font-semibold text-ink sm:text-[2.35rem]">{{ $title }}</h1>
        @isset($lead)<p class="mt-2 max-w-xl text-[15px] text-muted">{{ $lead }}</p>@endisset
    </div>
    @isset($actions)<div class="flex items-center gap-2">{{ $actions }}</div>@endisset
</header>
