@props(['label', 'name', 'hint' => null, 'id' => null])
@php $id = $id ?? 'f-'.str_replace(['[', ']', '.'], '-', $name); @endphp
<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $id }}" class="block text-[13.5px] font-semibold text-ink">{{ $label }}</label>
    {{ $slot }}
    @if ($hint)
        <p id="{{ $id }}-hint" class="text-[13px] text-muted">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="flex items-center gap-1.5 text-[13px] font-medium text-danger" role="alert">
            <x-ui.icon name="x" :size="14" /> {{ $message }}
        </p>
    @enderror
</div>
