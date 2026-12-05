@props(['post'])
<button type="button"
    x-data="bookmarkButton(@js(route('posts.bookmark', $post)), @js((bool) $post->bookmarked_by_viewer))"
    x-on:click="toggle()"
    x-bind:aria-pressed="saved.toString()"
    x-bind:class="saved ? 'text-brand dark:text-highlight bg-brand-soft' : 'text-muted hover:text-ink hover:bg-brand-soft'"
    class="inline-flex h-9 items-center gap-1.5 rounded-full px-2.5 text-[13.5px] font-semibold transition-colors"
    aria-pressed="{{ $post->bookmarked_by_viewer ? 'true' : 'false' }}">
    <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
        x-bind:fill="saved ? 'currentColor' : 'none'" fill="{{ $post->bookmarked_by_viewer ? 'currentColor' : 'none' }}"><path d="M19 21l-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
    <span x-text="saved ? 'Defterde' : 'Deftere ekle'">{{ $post->bookmarked_by_viewer ? 'Defterde' : 'Deftere ekle' }}</span>
</button>
