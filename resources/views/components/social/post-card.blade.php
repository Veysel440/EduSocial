@props(['post', 'full' => false])
{{-- Gönderi kartı. Soldaki defter kenar çizgisi türü kodlar; tür ayrıca etiketle yazılır (M29). --}}
<article {{ $attributes->merge(['class' => 'margin-card margin-'.$post->type->tone().' p-5 pr-5']) }} aria-labelledby="post-{{ $post->id }}-author">
    <div class="flex items-start justify-between gap-3">
        <x-social.author :user="$post->user" :time="$post->created_at" id="post-{{ $post->id }}-author" />
        <x-social.type-tag :type="$post->type" class="mt-1" />
    </div>

    @if ($post->isHidden())
        <p class="mt-3 flex items-center gap-2 rounded-[var(--radius-control)] bg-surface-sunk px-3 py-2 text-[13px] text-muted" role="note">
            <x-ui.icon name="eye-off" :size="16" />
            {{ auth()->id() === $post->user_id ? 'Şikâyetler nedeniyle inceleme bekliyor; şu an yalnız sen görüyorsun.' : 'Şikâyet eşiğiyle gizlendi; moderatör kararı bekleniyor.' }}
        </p>
    @endif

    <div class="mt-3.5 text-[15.5px] leading-[1.65] text-ink whitespace-pre-line break-words {{ $post->type === \App\Enums\PostType::Question ? 'font-display text-[18px] leading-[1.45] font-medium' : '' }}">{{ $full ? $post->content : \Illuminate\Support\Str::limit($post->content, 600) }}</div>

    @if ($url = $post->mediaUrl())
        <figure class="mt-4 overflow-hidden rounded-[10px] border border-rule bg-surface-sunk">
            <img src="{{ $url }}" alt="Gönderi görseli" loading="lazy" class="max-h-[460px] w-full object-cover">
        </figure>
    @endif

    <footer class="-ml-2 mt-3 flex flex-wrap items-center gap-1">
        <x-social.like-button :post="$post" />
        <a href="{{ route('posts.show', $post) }}#yorumlar" class="inline-flex h-9 items-center gap-1.5 rounded-full px-2.5 text-[13.5px] font-semibold text-muted transition-colors hover:bg-brand-soft hover:text-ink">
            <x-ui.icon name="comment" :size="18" /> {{ (int) $post->comments_count }}
            <span class="sr-only">yorum</span>
        </a>
        <x-social.bookmark-button :post="$post" />

        <span class="ml-auto flex items-center gap-1">
            @if (auth()->id() !== $post->user_id)
                <x-social.report-button type="post" :id="$post->id" />
            @endif
            @can('update', $post)
                <x-ui.button variant="ghost" size="sm" :href="route('posts.edit', $post)" icon="pencil" class="text-muted">Düzenle</x-ui.button>
            @endcan
            @can('delete', $post)
                <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Bu gönderi kalıcı olarak silinsin mi?')">
                    @csrf @method('DELETE')
                    <x-ui.button variant="danger-ghost" size="sm" icon="trash">Sil</x-ui.button>
                </form>
            @endcan
        </span>
    </footer>
</article>
