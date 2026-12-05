<x-layouts.app title="Profili düzenle">
    <x-ui.page-header eyebrow="Hesap" title="Profilin" />
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5 rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
        @csrf @method('PUT')
        <div class="flex items-center gap-4">
            <x-ui.avatar :user="$user" :size="64" />
            <x-ui.field label="Profil fotoğrafı" name="profile_picture" hint="JPG, PNG veya WebP; en çok 4 MB." class="flex-1">
                <x-ui.input name="profile_picture" type="file" accept="image/jpeg,image/png,image/webp" class="h-auto py-2" />
            </x-ui.field>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field label="Ad soyad" name="name"><x-ui.input name="name" :value="$user->name" required /></x-ui.field>
            <x-ui.field label="E-posta" name="email" hint="Değiştirirsen yeni adresi doğrulayana kadar hesabın kilitlenir."><x-ui.input name="email" type="email" :value="$user->email" required /></x-ui.field>
        </div>
        <x-ui.field label="Sınıf veya bölüm" name="class_or_department"><x-ui.input name="class_or_department" :value="$user->class_or_department" placeholder="ör. 11-B, Bilgisayar Mühendisliği" /></x-ui.field>
        <x-ui.field label="Hakkımda" name="about" hint="En çok 500 karakter."><x-ui.textarea name="about" :value="$user->about" rows="4" maxlength="500" ruled /></x-ui.field>
        <div class="flex justify-end gap-2 border-t border-rule pt-4">
            <x-ui.button variant="ghost" :href="route('profile.show', $user)">Vazgeç</x-ui.button>
            <x-ui.button icon="check">Kaydet</x-ui.button>
        </div>
    </form>

    <a href="{{ route('profile.security') }}" class="mt-4 flex items-center gap-3 rounded-[var(--radius-card)] border border-rule bg-surface px-5 py-4 text-[14.5px] shadow-page hover:bg-surface-sunk">
        <x-ui.icon name="shield" :size="18" class="text-muted" />
        <span class="flex-1"><strong class="font-semibold">Hesap güvenliği</strong> <span class="block text-[13px] text-muted">Parola ve iki adımlı doğrulama{{ $user->two_factor_confirmed_at ? ' (açık)' : '' }}.</span></span>
        <x-ui.icon name="arrow-right" :size="18" class="text-muted" />
    </a>

    <a href="{{ route('blocks.index') }}" class="mt-3 flex items-center gap-3 rounded-[var(--radius-card)] border border-rule bg-surface px-5 py-4 text-[14.5px] shadow-page hover:bg-surface-sunk">
        <x-ui.icon name="ban" :size="18" class="text-muted" />
        <span class="flex-1"><strong class="font-semibold">Engellediğin kişiler</strong> <span class="block text-[13px] text-muted">Engeli buradan kaldırabilirsin.</span></span>
        <x-ui.icon name="arrow-right" :size="18" class="text-muted" />
    </a>
    @if (auth()->user()->hasAudienceRole(\App\Enums\AudienceRole::Student) || auth()->user()->hasAudienceRole(\App\Enums\AudienceRole::Parent))
        <a href="{{ route('family.index') }}" class="mt-3 flex items-center gap-3 rounded-[var(--radius-card)] border border-rule bg-surface px-5 py-4 text-[14.5px] shadow-page hover:bg-surface-sunk">
            <x-ui.icon name="users" :size="18" class="text-muted" />
            <span class="flex-1"><strong class="font-semibold">Aile bağları</strong> <span class="block text-[13px] text-muted">Veli davet kodu ve bağlı hesaplar.</span></span>
            <x-ui.icon name="arrow-right" :size="18" class="text-muted" />
        </a>
    @endif
</x-layouts.app>
