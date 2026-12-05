@props(['user', 'size' => 40])
@php $px = (int) $size; @endphp
@if ($user?->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="" width="{{ $px }}" height="{{ $px }}" loading="lazy"
        {{ $attributes->merge(['class' => 'shrink-0 rounded-full object-cover ring-1 ring-rule']) }} style="width: {{ $px }}px; height: {{ $px }}px">
@else
    {{-- Baş harfler: kişiye özgü ama sabit bir ton, renk tek bilgi taşıyıcı değil --}}
    @php $hue = ($user?->id ?? 0) * 47 % 360; @endphp
    <span aria-hidden="true" {{ $attributes->merge(['class' => 'inline-grid shrink-0 place-items-center rounded-full font-display font-semibold text-ink ring-1 ring-rule']) }}
        style="width: {{ $px }}px; height: {{ $px }}px; font-size: {{ round($px * 0.4) }}px; background: oklch(0.9 0.045 {{ $hue }});">{{ $user?->initials ?? '?' }}</span>
@endif
