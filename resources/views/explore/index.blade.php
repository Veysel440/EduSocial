<x-layouts.app title="Keşfet">
    <x-ui.page-header eyebrow="Ara" title="Keşfet" />

    <form method="GET" action="{{ route('explore') }}" role="search" class="relative">
        <label for="q" class="sr-only">Gönderi ve kişi ara</label>
        <x-ui.icon name="search" :size="20" class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-muted" />
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Konu, kavram ya da kişi ara…"
            class="h-13 w-full rounded-full border border-line-strong bg-surface pr-4 pl-12 text-[16px] shadow-page placeholder:text-faint focus:border-focus focus:ring-[3px] focus:ring-focus/25 focus:outline-none">
    </form>

    @if ($people->isNotEmpty())
        <section class="mt-8" aria-labelledby="kisiler">
            <h2 id="kisiler" class="eyebrow mb-3">Kişiler</h2>
            <ul class="grid gap-2 sm:grid-cols-2">
                @foreach ($people as $person)
                    <li><a href="{{ route('profile.show', $person) }}" class="flex items-center gap-3 rounded-[var(--radius-control)] border border-rule bg-surface p-3 hover:shadow-page">
                        <x-ui.avatar :user="$person" :size="38" />
                        <span class="min-w-0"><span class="block truncate font-semibold">{{ $person->name }}</span><span class="block truncate text-[13px] text-muted">{{ $person->primaryAudienceLabel() }}{{ $person->class_or_department ? ' · '.$person->class_or_department : '' }}</span></span>
                    </a></li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-8" aria-labelledby="gonderiler">
        <h2 id="gonderiler" class="eyebrow mb-3">{{ $q !== '' ? '“'.$q.'” için gönderiler' : 'Son gönderiler' }}</h2>
        <x-social.feed-list :posts="$posts" empty="Eşleşen gönderi yok." empty-note="Başka bir kelime dene.">
            Daha genel bir kavramla ya da farklı yazımla aramayı deneyebilirsin.
        </x-social.feed-list>
    </section>
</x-layouts.app>
