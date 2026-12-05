@props(['posts', 'empty' => 'Henüz burada bir şey yok.', 'emptyNote' => null])
@if ($posts->isEmpty())
    <x-ui.empty :title="$empty" :note="$emptyNote">{{ $slot }}</x-ui.empty>
@else
    <div class="space-y-4">
        @foreach ($posts as $post)
            <x-social.post-card :post="$post" />
        @endforeach
    </div>
    @if ($posts->hasMorePages() || $posts->previousPageUrl())
        <nav class="mt-8 flex justify-between" aria-label="Sayfalar">
            @if ($posts->previousPageUrl())
                <x-ui.button variant="secondary" :href="$posts->previousPageUrl()" icon="arrow-left">Daha yeni</x-ui.button>
            @else <span></span> @endif
            @if ($posts->nextPageUrl())
                <x-ui.button variant="secondary" :href="$posts->nextPageUrl()">Daha eski <x-ui.icon name="arrow-right" :size="18" /></x-ui.button>
            @endif
        </nav>
    @endif
@endif
