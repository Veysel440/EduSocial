@props(['name', 'id' => null, 'options' => [], 'value' => null, 'placeholder' => null])
@php
$id = $id ?? 'f-'.str_replace(['[', ']', '.'], '-', $name);
$current = (string) old($name, $value);
@endphp
<select id="{{ $id }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'block w-full h-11 rounded-[var(--radius-control)] border border-line-strong bg-surface px-3 text-[15px] text-ink focus:outline-none focus:ring-[3px] focus:ring-focus/25 focus:border-focus']) }}>
    @if ($placeholder)<option value="">{{ $placeholder }}</option>@endif
    @foreach ($options as $val => $label)
        <option value="{{ $val }}" @selected($current === (string) $val)>{{ $label }}</option>
    @endforeach
</select>
