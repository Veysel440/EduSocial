<x-layouts.app :title="$user->name">
    <x-ui.page-header eyebrow="Kullanıcı" :title="$user->name">
        <x-slot:lead>{{ $user->email }} · {{ $user->created_at->translatedFormat('j F Y') }} tarihinde katıldı</x-slot:lead>
    </x-ui.page-header>
    @php $roles = $user->audienceRoles->keyBy(fn ($m) => $m->role->value); $edu = $roles->get('educator'); @endphp
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6 rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
        @csrf @method('PUT')
        <fieldset>
            <legend class="text-[13.5px] font-semibold">Kitle rolleri</legend>
            <p class="text-[13px] text-muted">Birden fazla seçilebilir.</p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                @foreach (\App\Enums\AudienceRole::cases() as $r)
                    <label class="flex items-center gap-2.5 rounded-[var(--radius-control)] border border-line px-3 py-2.5 text-[14.5px]">
                        <input type="checkbox" name="audience_roles[]" value="{{ $r->value }}" @checked($roles->has($r->value)) class="h-4 w-4 accent-[var(--color-brand)]"> {{ $r->label() }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        @if ($edu && ! $edu->verified_at)
            <label class="flex items-start gap-3 rounded-[var(--radius-control)] bg-highlight/25 p-4 text-[14.5px]">
                <input type="checkbox" name="verify_educator" value="1" class="mt-1 h-4 w-4 accent-[var(--color-brand)]">
                <span><strong>Eğitimci olarak doğrula.</strong> <span class="text-muted">Kurum belgesini kontrol ettiysen işaretle; duyuru paylaşabilir hale gelir.</span></span>
            </label>
        @elseif ($edu)
            <p class="flex items-center gap-2 text-[14px] text-success"><x-ui.icon name="shield" :size="16" /> {{ $edu->verified_at->translatedFormat('j F Y') }} tarihinde doğrulandı.</p>
        @endif
        <p class="flex flex-wrap items-center gap-2 text-[14px]">
            @if ($user->email_verified_at)<x-ui.badge tone="brand" icon="mail">E-posta doğrulandı</x-ui.badge>@else<x-ui.badge tone="outline" icon="mail">E-posta doğrulanmadı</x-ui.badge>@endif
            @if ($user->two_factor_confirmed_at)<x-ui.badge tone="brand" icon="shield">İki adımlı doğrulama açık</x-ui.badge>@else<x-ui.badge tone="outline" icon="shield">İki adımlı doğrulama kapalı</x-ui.badge>@endif
        </p>
        <x-ui.field label="Yetki rolü" name="staff_role" hint="Moderatör içerik kaldırabilir; yönetici kullanıcıları da yönetir. Personel yetkileri yalnız iki adımlı doğrulama açıkken çalışır.">
            <x-ui.select name="staff_role" :value="$user->staff_role->value" :options="collect(\App\Enums\StaffRole::cases())->mapWithKeys(fn ($r) => [$r->value => $r->label()])->all()" />
        </x-ui.field>
        <div class="flex justify-between gap-2 border-t border-rule pt-4">
            <x-ui.button variant="ghost" :href="route('admin.users.index')">Vazgeç</x-ui.button>
            <x-ui.button icon="check">Kaydet</x-ui.button>
        </div>
    </form>
    @unless ($user->is(auth()->user()) || $user->isStaff())
        <section class="mt-6 rounded-[var(--radius-card)] border border-rule bg-surface p-5 shadow-page">
            <h2 class="font-display text-[19px] font-semibold">Hesap askısı</h2>
            @if ($user->isSuspended())
                <p class="mt-2 text-[14.5px]"><x-ui.badge tone="danger" icon="ban">askıda</x-ui.badge> {{ $user->suspended_at->translatedFormat('j F Y H:i') }} · <span class="text-muted">{{ $user->suspension_reason }}</span></p>
                <form method="POST" action="{{ route('admin.users.unsuspend', $user) }}" class="mt-4">@csrf @method('DELETE')
                    <x-ui.button variant="secondary" size="sm" icon="check">Askıyı kaldır</x-ui.button>
                </form>
            @else
                <p class="mt-1 text-[14px] text-muted">Askıdaki hesap giriş yapamaz; açık oturumu bir sonraki istekte kapanır. İçerikleri silinmez.</p>
                <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="mt-4 space-y-3" onsubmit="return confirm('Hesap askıya alınsın mı?')">@csrf @method('PUT')
                    <x-ui.field label="Gerekçe" name="suspension_reason" hint="Denetim kaydına yazılır ve kullanıcıyla yapılacak görüşmede dayanak olur.">
                        <x-ui.textarea name="suspension_reason" rows="2" maxlength="500" required />
                    </x-ui.field>
                    <x-ui.button variant="danger" size="sm" icon="ban">Askıya al</x-ui.button>
                </form>
            @endif
        </section>
    @endunless
    @unless ($user->is(auth()->user()) || $user->isAdmin())
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-6 flex items-center justify-between gap-4 rounded-[var(--radius-card)] border border-danger/30 bg-danger-soft p-5" onsubmit="return confirm('Hesap ve tüm içerikleri silinsin mi? Bu geri alınamaz.')">
            @csrf @method('DELETE')
            <p class="text-[14px]"><strong class="text-danger">Hesabı sil.</strong> Gönderiler, yorumlar ve mesajlar da silinir.</p>
            <x-ui.button variant="danger" size="sm" icon="trash">Sil</x-ui.button>
        </form>
    @endunless
</x-layouts.app>
