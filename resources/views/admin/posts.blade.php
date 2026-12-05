<x-layouts.app title="Gönderiler" :wide="true">
    <x-ui.page-header eyebrow="Moderasyon" title="Gönderiler" />
    @include('admin._nav')
    <ul class="space-y-2">
        @foreach ($posts as $p)
            <li class="margin-card margin-{{ $p->type->tone() }} flex items-start gap-4 p-4">
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] text-muted"><strong class="text-ink">{{ $p->user->name }}</strong> · {{ $p->created_at->diffForHumans() }} · {{ $p->likes_count }} beğeni · {{ $p->comments_count }} yorum</p>
                    <a href="{{ route('posts.show', $p) }}" class="mt-1 block text-[14.5px] hover:underline">{{ \Illuminate\Support\Str::limit($p->content, 160) }}</a>
                </div>
                <form method="POST" action="{{ route('admin.posts.destroy', $p) }}" onsubmit="return confirm('Gönderi kaldırılsın mı?')">@csrf @method('DELETE')
                    <x-ui.button size="sm" variant="danger-ghost" icon="trash">Kaldır</x-ui.button>
                </form>
            </li>
        @endforeach
    </ul>
    <div class="mt-5">{{ $posts->links() }}</div>
</x-layouts.app>
