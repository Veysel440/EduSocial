<x-layouts.app :title="$user->name">
    <section class="relative mb-8 overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
        <div class="graph-paper h-28 border-b border-rule bg-canvas"></div>
        <div class="px-6 pb-6">
            <div class="-mt-11 flex flex-wrap items-end justify-between gap-3">
                <x-ui.avatar :user="$user" :size="88" class="ring-4 ring-surface" />
                @if (auth()->user()->is($user))
                    <x-ui.button variant="secondary" size="sm" :href="route('profile.edit')" icon="settings">Profili düzenle</x-ui.button>
                @else
                    <div class="flex flex-wrap items-center gap-1.5">
                        @unless ($iBlocked)
                            <x-ui.button variant="secondary" size="sm" :href="route('messages.index', ['kisi' => $user->id])" icon="mail">Mesaj</x-ui.button>
                        @endunless
                        <x-social.report-button type="user" :id="$user->id" />
                        @if ($iBlocked)
                            <form method="POST" action="{{ route('blocks.destroy', $user) }}">@csrf @method('DELETE')
                                <x-ui.button variant="secondary" size="sm" icon="ban">Engeli kaldır</x-ui.button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('blocks.store', $user) }}" onsubmit="return confirm('{{ e($user->name) }} engellensin mi? Birbirinizin gönderilerini görmeyecek ve mesajlaşamayacaksınız. Karşı tarafa bildirim gitmez.')">@csrf @method('PUT')
                                <x-ui.button variant="danger-ghost" size="sm" icon="ban">Engelle</x-ui.button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
            <h1 class="font-display mt-4 text-[30px] leading-tight font-semibold">{{ $user->name }}</h1>
            <div class="mt-2 flex flex-wrap gap-1.5">
                @foreach ($user->audienceRoles as $m)
                    <x-ui.badge :tone="$m->verified_at ? 'brand' : 'outline'" :icon="$m->verified_at && $m->role === \App\Enums\AudienceRole::Educator ? 'shield' : null">
                        {{ $m->role->label() }}{{ $m->role === \App\Enums\AudienceRole::Educator && ! $m->verified_at ? ' · doğrulama bekliyor' : '' }}
                    </x-ui.badge>
                @endforeach
                @if ($user->class_or_department)<x-ui.badge>{{ $user->class_or_department }}</x-ui.badge>@endif
            </div>
            @if ($user->about)<p class="mt-4 max-w-prose text-[15.5px] leading-relaxed whitespace-pre-line">{{ $user->about }}</p>@endif
            <p class="mt-4 text-[13.5px] text-muted"><strong class="text-ink">{{ $user->posts_count }}</strong> gönderi · {{ $user->created_at->translatedFormat('F Y') }} tarihinden beri</p>
        </div>
    </section>

    @if ($iBlocked)
        <x-ui.empty title="Bu kişiyi engelledin" icon="ban" note="Engeli kaldırdığında gönderileri yeniden görünür.">Birbirinizin gönderilerini görmüyor, yorum yapamıyor ve mesajlaşamıyorsunuz.</x-ui.empty>
    @else
        <h2 class="eyebrow mb-3">Gönderiler</h2>
        <x-social.feed-list :posts="$posts" empty="Henüz gönderi yok." />
    @endif
</x-layouts.app>
