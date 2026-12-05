<x-layouts.app title="Defterim">
    <x-ui.page-header eyebrow="Kişisel" title="Defterim">
        <x-slot:lead>Sonra dönmek için kaydettiğin notlar ve sorular.</x-slot:lead>
    </x-ui.page-header>

    @if ($posts->isEmpty())
        <x-ui.empty title="Defterin henüz boş" icon="bookmark" note="Güzel bir not görünce, deftere ekle.">
            Akıştaki gönderilerde “Deftere ekle”ye bastığında burada toplanır.
            <x-slot:actions><x-ui.button :href="route('feed')" variant="secondary">Akışa git</x-ui.button></x-slot:actions>
        </x-ui.empty>
    @else
        <ol class="space-y-4">
            @foreach ($posts as $post)
                <li class="relative">
                    {{-- Defter sayfa numarası: sade, animasyonsuz (M24 notu) --}}
                    <span class="font-display absolute -left-11 top-5 hidden text-[13px] text-faint tabular-nums lg:block" aria-hidden="true">s. {{ $loop->iteration }}</span>
                    <x-social.post-card :post="$post" />
                </li>
            @endforeach
        </ol>
        @if ($posts->nextPageUrl())
            <div class="mt-8 text-center"><x-ui.button variant="secondary" :href="$posts->nextPageUrl()">Sonraki sayfalar</x-ui.button></div>
        @endif
    @endif
</x-layouts.app>
