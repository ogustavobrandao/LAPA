
@props([
    'name',
    'label',
    'options' => [],
    'placeholder' => 'Todos',
    'value' => null,
])

@php
    $id = $attributes->get('id', str_replace(['[', ']'], '_', $name));
    $selected = (string) ($value ?? request()->input(str_replace(['[', ']'], ['.', ''], $name), ''));
@endphp

<div class="min-w-[150px] flex-1">
    <label
        for="{{ $id }}"
        class="mb-2 block text-sm font-medium text-slate-700"
    >
        {{ $label }}
    </label>

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        {{ $attributes->except('id')->class([
            'h-[42px] w-full rounded-lg border border-slate-200',
            'bg-white px-3 text-sm text-slate-700',
            'outline-none transition focus:border-emerald-600',
            'focus:ring-2 focus:ring-emerald-100',
        ]) }}
    >
        <option value="">{{ $placeholder }}</option>

        @foreach($options as $optionValue => $optionLabel)
            <option
                value="{{ $optionValue }}"
                @selected($selected === (string) $optionValue)
            >
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
</div>
