@props(['name', 'id' => null, 'type' => 'text', 'value' => null])
@php
$id = $id ?? 'f-'.str_replace(['[', ']', '.'], '-', $name);
$invalid = $errors->has($name);
@endphp
<input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
    @if ($type !== 'password' && $type !== 'file') value="{{ old($name, $value) }}" @endif
    @if ($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    {{ $attributes->merge(['class' => 'block w-full h-11 rounded-[var(--radius-control)] border bg-surface px-3.5 text-[15px] text-ink placeholder:text-faint transition-shadow focus:outline-none focus:ring-[3px] focus:ring-focus/25 focus:border-focus '.($invalid ? 'border-danger' : 'border-line-strong')]) }}>
