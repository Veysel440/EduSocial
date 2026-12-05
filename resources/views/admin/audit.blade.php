@php
    $labels = [
        'content.auto_hidden' => 'İçerik otomatik gizlendi',
        'report.resolved' => 'Şikâyet sonuçlandı',
        'report.dismissed' => 'Şikâyet reddedildi',
        'post.removed' => 'Gönderi kaldırıldı',
        'comment.removed' => 'Yorum kaldırıldı',
        'user.roles_changed' => 'Roller değişti',
        'user.suspended' => 'Hesap askıya alındı',
        'user.unsuspended' => 'Askı kaldırıldı',
        'user.deleted' => 'Hesap silindi',
        'user.two_factor_enabled' => 'İki adımlı doğrulama açıldı',
        'user.two_factor_disabled' => 'İki adımlı doğrulama kapatıldı',
        'user.recovery_codes_regenerated' => 'Kurtarma kodları yenilendi',
        'guardian_link.requested' => 'Aile bağı istendi',
        'guardian_link.approved' => 'Aile bağı onaylandı',
        'guardian_link.rejected' => 'Aile bağı isteği reddedildi',
        'guardian_link.removed' => 'Aile bağı kaldırıldı',
    ];
@endphp
<x-layouts.app title="Denetim kaydı" :wide="true">
    <x-ui.page-header eyebrow="Yönetim" title="Denetim kaydı">
        <x-slot:lead>Yönetim ve moderasyon eylemlerinin değiştirilemez kaydı. Kayıtlar düzenlenemez ve silinemez.</x-slot:lead>
    </x-ui.page-header>
    @include('admin._nav')

    <form method="GET" class="mb-5 flex max-w-sm items-end gap-2">
        <x-ui.field label="Eylem" name="eylem" class="flex-1">
            <x-ui.select name="eylem" :value="$action" placeholder="Tümü" :options="$actions->mapWithKeys(fn ($a) => [$a => $labels[$a] ?? $a])->all()" />
        </x-ui.field>
        <x-ui.button variant="secondary" size="md">Süz</x-ui.button>
    </form>

    @if ($logs->isEmpty())
        <x-ui.empty title="Henüz kayıt yok" icon="scroll">Yönetim eylemleri burada listelenir.</x-ui.empty>
    @else
        <ol class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface text-[14px] shadow-page">
            @foreach ($logs as $log)
                <li class="grid gap-x-4 gap-y-1 px-5 py-3 sm:grid-cols-[11rem_1fr] [&+&]:border-t [&+&]:border-rule">
                    <time class="text-[13px] text-muted tabular-nums" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->translatedFormat('j M Y H:i') }}</time>
                    <div class="min-w-0">
                        <p><strong class="font-semibold">{{ $labels[$log->action] ?? $log->action }}</strong>
                            <span class="text-muted">· {{ $log->actor?->name ?? 'Sistem' }}</span>
                            @if ($log->subject_label)<span class="text-muted">· {{ $log->subject_label }}</span>@endif
                        </p>
                        @if ($log->metadata)
                            <p class="mt-0.5 truncate font-mono text-[12px] text-muted" title="{{ json_encode($log->metadata, JSON_UNESCAPED_UNICODE) }}">{{ json_encode($log->metadata, JSON_UNESCAPED_UNICODE) }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
        <div class="mt-6">{{ $logs->links() }}</div>
    @endif
</x-layouts.app>
