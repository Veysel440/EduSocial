@props(['comment'])
<li id="yorum-{{ $comment->id }}" class="flex gap-3 py-4 [&+&]:border-t [&+&]:border-rule">
    <x-ui.avatar :user="$comment->user" :size="34" />
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-baseline gap-x-2">
            <a href="{{ route('profile.show', $comment->user) }}" class="text-[14.5px] font-semibold text-ink hover:underline">{{ $comment->user->name }}</a>
            <time class="text-[12.5px] text-muted" datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
            @if ($comment->hidden_at)<x-ui.badge icon="eye-off">inceleme bekliyor</x-ui.badge>@endif
            <span class="ml-auto flex items-center gap-3">
            @if (auth()->id() !== $comment->user_id)
                <x-social.report-button type="comment" :id="$comment->id" compact />
            @endif
            @can('delete', $comment)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Yorum kaldırılsın mı?')">
                    @csrf @method('DELETE')
                    <button class="text-[12.5px] font-semibold text-muted hover:text-danger">Kaldır</button>
                </form>
            @endcan
            </span>
        </div>
        <p class="mt-1 text-[15px] leading-relaxed whitespace-pre-line break-words text-ink">{{ $comment->comment_text }}</p>
    </div>
</li>
