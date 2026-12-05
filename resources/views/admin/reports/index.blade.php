@php
    use App\Enums\ReportStatus;
    use App\Enums\ReportSubject;
    $priorityBadge = fn (int $p) => match ($p) { 2 => ['danger', 'Acil'], 1 => ['highlight', 'Yüksek'], default => ['neutral', 'Normal'] };
@endphp
<x-layouts.app title="Şikâyetler" :wide="true">
    <x-ui.page-header eyebrow="Moderasyon" title="Şikâyet kuyruğu">
        <x-slot:lead>Aynı içerik hakkındaki şikâyetler tek vakada toplanır. Sıra: önce öncelik, sonra en eski bildirim.</x-slot:lead>
    </x-ui.page-header>
    @include('admin._nav')

    <nav class="mb-5 flex gap-1.5" aria-label="Durum">
        @foreach (ReportStatus::cases() as $s)
            <a href="{{ route('admin.reports.index', ['durum' => $s->value]) }}" @if ($status === $s) aria-current="page" @endif
                class="rounded-full px-3.5 py-1.5 text-[13.5px] font-semibold {{ $status === $s ? 'bg-ink text-canvas' : 'text-muted hover:bg-surface' }}">{{ $s->label() }}</a>
        @endforeach
    </nav>

    @if ($cases !== null)
        @if ($cases->isEmpty())
            <x-ui.empty title="Kuyruk boş" icon="check" note="Yeni şikâyetler burada belirir.">Şu an incelenmeyi bekleyen bir şey yok.</x-ui.empty>
        @endif

        <div class="space-y-4">
            @foreach ($cases as $case)
                @php
                    $type = $case->subject_type;
                    $key = $type->value.':'.$case->subject_id;
                    $items = $reports[$key] ?? collect();
                    $first = $items->first();
                    $subject = $subjects[$type->value][$case->subject_id] ?? null;
                    [$tone, $plabel] = $priorityBadge((int) $case->top_priority);
                    $tint = (int) $case->top_priority >= 2 ? 'margin-note' : ((int) $case->top_priority === 1 ? 'margin-question' : 'margin-announcement');
                @endphp
                <article class="margin-card {{ $tint }} p-5" aria-labelledby="vaka-{{ $loop->index }}">
                    <header class="flex flex-wrap items-center gap-2">
                        <x-ui.badge :tone="$tone" icon="flag">{{ $plabel }}</x-ui.badge>
                        <h2 id="vaka-{{ $loop->index }}" class="text-[15px] font-semibold">{{ \Illuminate\Support\Str::ucfirst($type->label()) }} · {{ $first?->reportedUser?->name ?? 'silinmiş hesap' }}</h2>
                        <span class="text-[13px] text-muted">{{ $case->reports_count }} şikâyet · ilki {{ \Illuminate\Support\Carbon::parse($case->first_reported_at)->diffForHumans() }}</span>
                        @if ($subject === null)
                            <x-ui.badge tone="outline">içerik silinmiş</x-ui.badge>
                        @elseif ($subject->getAttribute('hidden_at'))
                            <x-ui.badge icon="eye-off">otomatik gizlendi</x-ui.badge>
                        @elseif ($subject instanceof \App\Models\User && $subject->isSuspended())
                            <x-ui.badge tone="danger" icon="ban">askıda</x-ui.badge>
                        @endif
                        @if ($subject instanceof \App\Models\Post)
                            <a href="{{ route('posts.show', $subject) }}" class="ml-auto text-[13px] font-semibold text-brand hover:underline dark:text-highlight">Gönderiyi aç</a>
                        @elseif ($subject instanceof \App\Models\User)
                            <a href="{{ route('profile.show', $subject) }}" class="ml-auto text-[13px] font-semibold text-brand hover:underline dark:text-highlight">Profili aç</a>
                        @endif
                    </header>

                    <blockquote class="mt-3 rounded-[var(--radius-control)] border border-rule bg-surface-sunk px-4 py-3 text-[14.5px] leading-relaxed whitespace-pre-line break-words">{{ \Illuminate\Support\Str::limit($first?->snapshot ?? '', 900) }}</blockquote>
                    <p class="mt-1 text-[12px] text-muted">Şikâyet anındaki metin.</p>

                    <ul class="mt-3 space-y-1.5 text-[14px]">
                        @foreach ($items as $r)
                            <li class="flex flex-wrap items-baseline gap-x-2">
                                <strong class="font-semibold">{{ $r->reason->label() }}</strong>
                                <span class="text-muted">— {{ $r->reporter?->name ?? 'silinmiş hesap' }}, {{ $r->created_at->diffForHumans() }}</span>
                                @if ($r->details)<span class="basis-full pl-3 text-muted italic">“{{ $r->details }}”</span>@endif
                            </li>
                        @endforeach
                    </ul>

                    <form method="POST" action="{{ route('admin.reports.decide', ['type' => $type->value, 'id' => $case->subject_id]) }}" class="mt-4 flex flex-wrap items-end gap-3 border-t border-rule pt-4">
                        @csrf
                        <fieldset class="flex flex-wrap gap-1.5">
                            <legend class="sr-only">Karar</legend>
                            @php
                                $options = ['dismiss' => 'İhlal yok'];
                                if ($subject !== null && $type !== ReportSubject::User) $options = ['remove' => 'İçeriği kaldır'] + $options;
                                if ($subject !== null && $type === ReportSubject::User && auth()->user()->can('manage-users') && ! $subject->isStaff()) $options = ['suspend' => 'Hesabı askıya al'] + $options;
                            @endphp
                            @foreach ($options as $value => $text)
                                <label class="flex cursor-pointer items-center gap-2 rounded-full border border-line px-3 py-1.5 text-[13.5px] font-semibold has-[:checked]:border-ink has-[:checked]:bg-ink has-[:checked]:text-canvas">
                                    <input type="radio" name="decision" value="{{ $value }}" required class="sr-only"> {{ $text }}
                                </label>
                            @endforeach
                        </fieldset>
                        <label class="min-w-[14rem] flex-1">
                            <span class="sr-only">Not</span>
                            <input name="note" maxlength="1000" placeholder="Not (denetim kaydına yazılır)" class="h-10 w-full rounded-[var(--radius-control)] border border-line-strong bg-surface px-3 text-[14px] focus:border-focus focus:ring-[3px] focus:ring-focus/25 focus:outline-none">
                        </label>
                        <x-ui.button size="sm" icon="check">Kararı uygula</x-ui.button>
                    </form>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $cases->links() }}</div>
    @else
        @if ($closed->isEmpty())
            <x-ui.empty title="Kayıt yok" icon="scroll">Bu durumda şikâyet bulunmuyor.</x-ui.empty>
        @else
            <ul class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface text-[14px] shadow-page">
                @foreach ($closed as $r)
                    <li class="flex flex-wrap items-baseline gap-x-3 gap-y-1 px-5 py-3 [&+&]:border-t [&+&]:border-rule">
                        <span class="font-semibold">{{ \Illuminate\Support\Str::ucfirst($r->subject_type->label()) }}</span>
                        <span>{{ $r->reason->label() }}</span>
                        <span class="text-muted">bildiren {{ $r->reporter?->name ?? '—' }} · hakkında {{ $r->reportedUser?->name ?? '—' }}</span>
                        <span class="ml-auto text-muted">{{ $r->resolver?->name ?? '—' }}, {{ $r->resolved_at?->diffForHumans() }}</span>
                        @if ($r->resolution_note)<span class="basis-full text-muted italic">{{ $r->resolution_note }}</span>@endif
                    </li>
                @endforeach
            </ul>
            <div class="mt-6">{{ $closed->links() }}</div>
        @endif
    @endif
</x-layouts.app>
