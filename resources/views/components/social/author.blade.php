@props(['user', 'time' => null, 'size' => 40])
<div {{ $attributes->merge(['class' => 'flex min-w-0 items-center gap-3']) }}>
    <a href="{{ route('profile.show', $user) }}" class="rounded-full" tabindex="-1"><x-ui.avatar :user="$user" :size="$size" /></a>
    <div class="min-w-0 leading-tight">
        <a href="{{ route('profile.show', $user) }}" class="block truncate text-[15px] font-semibold text-ink hover:underline">{{ $user->name }}</a>
        <p class="mt-0.5 flex flex-wrap items-center gap-x-1.5 text-[13px] text-muted">
            @if ($label = $user->primaryAudienceLabel())
                <span>{{ $label }}</span>
                @if ($user->isVerifiedEducator())
                    <span class="inline-flex items-center gap-0.5 text-success" title="Doğrulanmış eğitimci"><x-ui.icon name="shield" :size="13" /><span class="sr-only">doğrulanmış</span></span>
                @endif
            @endif
            @if ($time)
                <span aria-hidden="true">·</span>
                <time datetime="{{ $time->toIso8601String() }}" title="{{ $time->translatedFormat('j F Y H:i') }}">{{ $time->diffForHumans() }}</time>
            @endif
        </p>
    </div>
</div>
