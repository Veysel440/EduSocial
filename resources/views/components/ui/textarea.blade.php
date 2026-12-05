@props(['name', 'id' => null, 'value' => null, 'ruled' => false, 'rows' => 4])
@php
$id = $id ?? 'f-'.str_replace(['[', ']', '.'], '-', $name);
$invalid = $errors->has($name);
@endphp
<textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
    @if ($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    {{ $attributes->merge(['class' => 'block w-full resize-y rounded-[var(--radius-control)] border bg-surface px-3.5 py-2 text-[15px] text-ink placeholder:text-faint focus:outline-none focus:ring-[3px] focus:ring-focus/25 focus:border-focus '.($ruled ? 'ruled ' : '').($invalid ? 'border-danger' : 'border-line-strong')]) }}>{{ old($name, $value) }}</textarea>
