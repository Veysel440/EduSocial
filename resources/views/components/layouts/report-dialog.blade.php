{{--
    Tek, global şikâyet penceresi. Butonlar `report` olayıyla { type, id, label } gönderir.
    Doğrulama hatasında pencere eski değerlerle yeniden açılır (StoreReportRequest hata torbası: report).
--}}
@php
    $bag = $errors->getBag('report');
    $reopen = $bag->any() ? ['type' => old('subject_type'), 'id' => (int) old('subject_id'), 'reason' => old('reason'), 'details' => old('details')] : null;
@endphp
<div x-data="reportDialog(@js($reopen))" x-on:report.window="open($event.detail)">
    <dialog x-ref="dialog" aria-labelledby="sikayet-baslik" aria-describedby="sikayet-aciklama"
        class="m-auto w-[min(32rem,calc(100vw-2rem))] rounded-[var(--radius-card)] border border-rule bg-surface p-0 text-ink shadow-lift backdrop:bg-ink/45 backdrop:backdrop-blur-[2px]">
        <form method="POST" action="{{ route('reports.store') }}" class="margin-card margin-note border-0 p-6 pl-8 shadow-none">
            @csrf
            <input type="hidden" name="subject_type" x-bind:value="type">
            <input type="hidden" name="subject_id" x-bind:value="id">

            <p class="eyebrow">Bildir</p>
            <h2 id="sikayet-baslik" class="font-display mt-1 text-[22px] leading-tight font-semibold">Bu <span x-text="label">içerik</span> neden sorunlu?</h2>
            <p id="sikayet-aciklama" class="mt-1.5 text-[14px] text-muted">Bildirimin gizlidir: bildirilen kişiye kim olduğun söylenmez. Sonucu sana haber veririz.</p>

            <fieldset class="mt-5">
                <legend class="sr-only">Gerekçe</legend>
                <div class="grid gap-1.5">
                    @foreach (\App\Enums\ReportReason::cases() as $reason)
                        <label class="flex cursor-pointer items-center gap-3 rounded-[var(--radius-control)] border border-line px-3.5 py-2.5 text-[14.5px] has-[:checked]:border-brand has-[:checked]:bg-brand-soft dark:has-[:checked]:border-highlight">
                            <input type="radio" name="reason" value="{{ $reason->value }}" x-model="reason" required class="h-4 w-4 accent-[var(--color-brand)]">
                            <span class="flex-1">{{ $reason->label() }}</span>
                            @if ($reason->priority() >= 2)<x-ui.badge tone="danger">acil</x-ui.badge>@endif
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <p x-show="reason === 'child_safety' || reason === 'self_harm'" x-cloak role="note"
                class="mt-3 flex items-start gap-2 rounded-[var(--radius-control)] bg-danger-soft px-3.5 py-3 text-[14px] text-danger">
                <x-ui.icon name="shield" :size="18" class="mt-0.5" />
                <span>Biri şu an tehlikedeyse hemen <strong>112</strong>'yi ara ve güvendiğin bir yetişkine haber ver. Bildirimin moderatörlerin önüne ilk sırada düşer.</span>
            </p>
            <p x-show="type === 'message'" x-cloak class="mt-3 text-[13.5px] text-muted">Yalnız bildirdiğin bu mesajın metni moderatörlerle paylaşılır.</p>

            <div class="mt-4 space-y-1.5">
                <label for="sikayet-detay" class="block text-[13.5px] font-semibold">Eklemek istediğin bir şey var mı? <span class="font-normal text-muted">(isteğe bağlı)</span></label>
                <textarea id="sikayet-detay" name="details" rows="3" maxlength="1000" x-model="details"
                    class="ruled block w-full resize-y rounded-[var(--radius-control)] border border-line-strong bg-surface px-3.5 py-2 text-[15px] focus:border-focus focus:ring-[3px] focus:ring-focus/25 focus:outline-none"></textarea>
            </div>

            @if ($bag->any())
                <p class="mt-3 flex items-center gap-1.5 text-[13.5px] font-medium text-danger" role="alert"><x-ui.icon name="x" :size="14" /> {{ $bag->first() }}</p>
            @endif

            <div class="mt-5 flex justify-end gap-2">
                <x-ui.button type="button" variant="ghost" x-on:click="close()">Vazgeç</x-ui.button>
                <x-ui.button variant="danger" icon="flag" x-bind:disabled="!reason">Bildir</x-ui.button>
            </div>
        </form>
    </dialog>
</div>
