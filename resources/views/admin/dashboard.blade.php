<x-layouts.app title="Yönetim" :wide="true">
    <x-ui.page-header eyebrow="Yönetim · {{ auth()->user()->staff_role->label() }}" title="Öğretmenler odası" />
    @include('admin._nav')

    @if ($stats['openReports'] > 0)
        <a href="{{ route('admin.reports.index') }}" class="mb-5 flex items-center gap-3 rounded-[var(--radius-card)] border px-5 py-4 shadow-page {{ $stats['urgentReports'] > 0 ? 'border-danger/40 bg-danger-soft text-danger' : 'border-rule bg-highlight/20' }}">
            <x-ui.icon name="flag" :size="20" />
            <span class="flex-1 text-[15px]"><strong>{{ $stats['openReports'] }} açık şikâyet</strong>@if ($stats['urgentReports'] > 0), {{ $stats['urgentReports'] }} tanesi acil (çocuk güvenliği veya kendine zarar)@endif</span>
            <span class="text-[14px] font-semibold">Kuyruğa git</span><x-ui.icon name="arrow-right" :size="18" />
        </a>
    @endif

    @if ($stats['pendingFamily'] > 0 && auth()->user()->can('manage-users'))
        <a href="{{ route('admin.family.index') }}" class="mb-5 flex items-center gap-3 rounded-[var(--radius-card)] border border-rule bg-brand-soft px-5 py-4 shadow-page">
            <x-ui.icon name="users" :size="20" />
            <span class="flex-1 text-[15px]"><strong>{{ $stats['pendingFamily'] }} aile bağı</strong> okul onayı bekliyor</span>
            <span class="text-[14px] font-semibold">İncele</span><x-ui.icon name="arrow-right" :size="18" />
        </a>
    @endif

    <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ([['Kullanıcı', $stats['users'], 'users'], ['Gönderi', $stats['posts'], 'pencil'], ['Yorum', $stats['comments'], 'comment'], ['Doğrulama bekleyen', $stats['pendingEducators'], 'shield']] as [$label, $value, $icon])
            <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-5 shadow-page">
                <dt class="flex items-center gap-2 text-[13px] font-semibold text-muted"><x-ui.icon :name="$icon" :size="16" />{{ $label }}</dt>
                <dd class="font-display mt-2 text-[34px] leading-none font-semibold tabular-nums">{{ number_format($value, 0, ',', '.') }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-[var(--radius-card)] border border-rule bg-surface p-5 shadow-page">
            <h2 class="font-display text-[20px] font-semibold">Eğitimci doğrulama kuyruğu</h2>
            <p class="mt-1 text-[13.5px] text-muted">Doğrulanmadan duyuru paylaşamazlar.</p>
            @forelse ($pending as $m)
                <div class="mt-3 flex items-center justify-between gap-3 border-t border-rule pt-3">
                    <span class="min-w-0"><span class="block truncate font-semibold">{{ $m->user->name }}</span><span class="block text-[13px] text-muted">{{ $m->created_at->diffForHumans() }} başvurdu</span></span>
                    @can('manage-users')<x-ui.button size="sm" variant="secondary" :href="route('admin.users.edit', $m->user)">İncele</x-ui.button>@endcan
                </div>
            @empty
                <p class="font-display mt-6 text-[16px] text-muted italic">Kuyruk boş.</p>
            @endforelse
        </section>
        <section class="rounded-[var(--radius-card)] border border-rule bg-surface p-5 shadow-page">
            <h2 class="font-display text-[20px] font-semibold">Son gönderiler</h2>
            @foreach ($recentPosts as $p)
                <a href="{{ route('posts.show', $p) }}" class="mt-3 flex items-start gap-3 border-t border-rule pt-3 hover:text-brand">
                    <x-social.type-tag :type="$p->type" class="mt-0.5" />
                    <span class="min-w-0 text-[14px]"><strong>{{ $p->user->name }}</strong> <span class="text-muted">{{ \Illuminate\Support\Str::limit($p->content, 80) }}</span></span>
                </a>
            @endforeach
        </section>
    </div>
</x-layouts.app>
