@props(['type', 'id', 'compact' => false])
{{-- Global şikâyet penceresini açar (layouts/report-dialog). Sahibine gösterilmez; bunu çağıran taraf kontrol eder. --}}
@php $label = \App\Enums\ReportSubject::from($type)->label(); @endphp
<button type="button" x-data x-on:click="$dispatch('report', { type: '{{ $type }}', id: {{ (int) $id }}, label: '{{ $label }}' })"
    {{ $attributes->merge(['class' => $compact
        ? 'text-[12.5px] font-semibold text-muted hover:text-danger'
        : 'inline-flex h-9 items-center gap-1.5 rounded-[var(--radius-control)] px-3 text-[13.5px] font-semibold text-muted hover:bg-danger-soft hover:text-danger']) }}>
    @unless ($compact)<x-ui.icon name="flag" :size="16" />@endunless
    Bildir<span class="sr-only"> ({{ $label }})</span>
</button>
