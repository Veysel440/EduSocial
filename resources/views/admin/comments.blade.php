<x-layouts.app title="Yorumlar" :wide="true">
    <x-ui.page-header eyebrow="Moderasyon" title="Yorumlar" />
    @include('admin._nav')
    <ul class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
        @foreach ($comments as $c)
            <li class="flex items-start gap-4 border-b border-rule p-4 last:border-0">
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] text-muted"><strong class="text-ink">{{ $c->user->name }}</strong> · {{ $c->created_at->diffForHumans() }} · <a class="underline" href="{{ route('posts.show', $c->post_id) }}">{{ \Illuminate\Support\Str::limit($c->post->content, 50) }}</a></p>
                    <p class="mt-1 text-[14.5px]">{{ $c->comment_text }}</p>
                </div>
                <form method="POST" action="{{ route('admin.comments.destroy', $c) }}" onsubmit="return confirm('Yorum kaldırılsın mı?')">@csrf @method('DELETE')
                    <x-ui.button size="sm" variant="danger-ghost" icon="trash">Kaldır</x-ui.button>
                </form>
            </li>
        @endforeach
    </ul>
    <div class="mt-5">{{ $comments->links() }}</div>
</x-layouts.app>
