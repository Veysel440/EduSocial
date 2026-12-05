@php
    // Fortify durum anahtarlarını kullanıcı diline çevir; diğer mesajlar olduğu gibi gösterilir.
    $statusText = [
        'verification-link-sent' => 'Doğrulama bağlantısı e-posta adresine gönderildi.',
        'password-updated' => 'Parolan değişti.',
        'two-factor-authentication-enabled' => 'Kurulum başladı: kodu doğrulama uygulamana ekle ve ilk kodu gir.',
        'two-factor-authentication-confirmed' => 'İki adımlı doğrulama açıldı.',
        'two-factor-authentication-disabled' => 'İki adımlı doğrulama kapatıldı.',
        'recovery-codes-generated' => 'Yeni kurtarma kodların üretildi; eskileri artık geçersiz.',
    ][session('status')] ?? session('status');
@endphp
@if (session('status'))
    <div role="status" class="mb-5 flex items-start gap-2.5 rounded-[var(--radius-control)] border border-brand-soft bg-brand-soft/60 px-4 py-3 text-[14.5px] text-ink">
        <x-ui.icon name="check" :size="18" class="mt-0.5 text-success" />
        <span>{{ $statusText }}</span>
    </div>
@endif
@if ($errors->any() && ! ($silentErrors ?? false))
    <div role="alert" class="mb-5 rounded-[var(--radius-control)] border border-danger/30 bg-danger-soft px-4 py-3 text-[14.5px] text-danger">
        {{ $errors->first() }}
    </div>
@endif
