<x-layouts.app title="Kullanıcılar" :wide="true">
    <x-ui.page-header eyebrow="Yönetim" title="Kullanıcılar" />
    @include('admin._nav')
    <form method="GET" class="mb-4 flex gap-2" role="search">
        <label for="uq" class="sr-only">Kullanıcı ara</label>
        <x-ui.input name="q" id="uq" :value="$q" placeholder="Ad veya e-posta" class="max-w-sm" />
        <x-ui.button variant="secondary" icon="search">Ara</x-ui.button>
    </form>
    <div class="overflow-x-auto rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
        <table class="w-full text-left text-[14px]">
            <thead class="border-b border-rule text-[12px] tracking-wide text-muted uppercase">
                <tr><th class="px-4 py-3 font-semibold">Kişi</th><th class="px-4 py-3 font-semibold">Kitle</th><th class="px-4 py-3 font-semibold">Yetki</th><th class="px-4 py-3 font-semibold">Gönderi</th><th class="px-4 py-3"><span class="sr-only">İşlem</span></th></tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr class="border-b border-rule last:border-0">
                        <td class="px-4 py-3"><div class="flex items-center gap-3"><x-ui.avatar :user="$u" :size="32" /><span><span class="block font-semibold">{{ $u->name }}</span><span class="block text-[12.5px] text-muted">{{ $u->email }}</span></span></div></td>
                        <td class="px-4 py-3"><div class="flex flex-wrap gap-1">@foreach ($u->audienceRoles as $m)<x-ui.badge :tone="$m->verified_at ? 'brand' : 'outline'">{{ $m->role->label() }}@unless ($m->verified_at) ?@endunless</x-ui.badge>@endforeach</div></td>
                        <td class="px-4 py-3">@if ($u->isStaff())<x-ui.badge tone="highlight" icon="shield">{{ $u->staff_role->label() }}</x-ui.badge>@else<span class="text-muted">—</span>@endif</td>
                        <td class="px-4 py-3 tabular-nums">{{ $u->posts_count }}</td>
                        <td class="px-4 py-3 text-right">@can('manage-users')<x-ui.button size="sm" variant="ghost" :href="route('admin.users.edit', $u)">Düzenle</x-ui.button>@endcan</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
</x-layouts.app>
