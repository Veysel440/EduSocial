<x-layouts.app :title="\Illuminate\Support\Str::limit($post->content, 50)">
    <a href="{{ url()->previous() === url()->current() ? route('feed') : url()->previous() }}" class="mb-5 inline-flex items-center gap-1.5 text-[14px] font-semibold text-muted hover:text-ink"><x-ui.icon name="arrow-left" :size="16" /> Geri</a>

    <x-social.post-card :post="$post" :full="true" />

    <section id="yorumlar" class="mt-8" aria-labelledby="yorumlar-baslik">
        <h2 id="yorumlar-baslik" class="font-display text-[22px] font-semibold">
            {{ $post->type === \App\Enums\PostType::Question ? 'Cevaplar' : 'Yorumlar' }}
            <span class="text-muted">({{ $comments->count() }})</span>
        </h2>

        <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-4 rounded-[var(--radius-card)] border border-rule bg-surface p-4 shadow-page">
            @csrf
            <x-ui.field :label="$post->type === \App\Enums\PostType::Question ? 'Cevabın' : 'Yorumun'" name="comment_text">
                <x-ui.textarea name="comment_text" rows="3" maxlength="500" ruled required placeholder="Kibar, açık ve faydalı ol." />
            </x-ui.field>
            <div class="mt-3 flex justify-end"><x-ui.button size="sm" icon="send">Gönder</x-ui.button></div>
        </form>

        @if ($comments->isEmpty())
            <p class="font-display mt-6 text-center text-[17px] text-muted italic">Henüz kimse yazmadı. İlk sen ol.</p>
        @else
            <ol class="mt-2">
                @foreach ($comments as $comment)
                    <x-social.comment :comment="$comment" />
                @endforeach
            </ol>
        @endif
    </section>
</x-layouts.app>
