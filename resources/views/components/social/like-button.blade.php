@props(['post'])
<button type="button"
    x-data="likeButton(@js(route('posts.like', $post)), @js((bool) $post->liked_by_viewer), @js((int) $post->likes_count))"
    x-on:click="toggle()"
    x-bind:aria-pressed="liked.toString()"
    x-bind:class="liked ? 'text-danger' : 'text-muted hover:text-ink'"
    class="group inline-flex h-9 items-center gap-1.5 rounded-full px-2.5 text-[13.5px] font-semibold transition-colors hover:bg-danger-soft"
    aria-pressed="{{ $post->liked_by_viewer ? 'true' : 'false' }}">
    <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
        x-bind:fill="liked ? 'currentColor' : 'none'" fill="{{ $post->liked_by_viewer ? 'currentColor' : 'none' }}"
        class="transition-transform group-active:scale-90"><path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/></svg>
    <span x-text="count">{{ (int) $post->likes_count }}</span>
    <span class="sr-only" x-text="liked ? 'Beğenmekten vazgeç' : 'Beğen'">Beğen</span>
</button>
