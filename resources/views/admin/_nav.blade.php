<nav class="mb-6 flex gap-1 overflow-x-auto shadow-[inset_0_-1px_0_var(--color-rule)] [scrollbar-width:none]" aria-label="Yönetim bölümleri">
    @foreach ([['admin.dashboard', 'Genel bakış', 'access-admin'], ['admin.users.index', 'Kullanıcılar', 'access-admin'], ['admin.posts.index', 'Gönderiler', 'moderate-content'], ['admin.comments.index', 'Yorumlar', 'moderate-content'], ['admin.reports.index', 'Şikâyetler', 'moderate-content'], ['admin.family.index', 'Aile bağları', 'manage-users'], ['admin.audit', 'Denetim kaydı', 'manage-users']] as [$r, $l, $ability])
        @can($ability)
            @php $on = request()->routeIs($r) || (str_ends_with($r, '.index') && request()->routeIs(str_replace('.index', '.*', $r))); @endphp
            <a href="{{ route($r) }}" @if ($on) aria-current="page" @endif class="shrink-0 border-b-2 px-3 py-2.5 text-[14px] font-semibold {{ $on ? 'border-brand text-ink' : 'border-transparent text-muted hover:text-ink' }}">{{ $l }}</a>
        @endcan
    @endforeach
</nav>
