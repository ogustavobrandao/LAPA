@props([
    'name',
    'label' => null,
    'description' => null,
    'checked' => false,
    'value' => '1',
    'disabled' => false,
])

<label class="inline-flex cursor-pointer items-center gap-3">
    @unless ($disabled)
        <input type="hidden" name="{{ $name }}" value="0">
    @endunless

    <input
        type="checkbox"
        id="{{ $attributes->get('id', $name) }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @checked($checked)
        @disabled($disabled)
        {{ $attributes->except('id')->class(['peer sr-only']) }}
    >

    <span
        aria-hidden="true"
        class="relative h-6 w-11 shrink-0 rounded-full bg-slate-300
               transition-colors duration-200
               peer-checked:bg-emerald-700
               peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500
               peer-focus-visible:ring-offset-2
               peer-disabled:opacity-50
               after:absolute after:left-0.5 after:top-0.5
               after:h-5 after:w-5 after:rounded-full
               after:bg-white after:shadow-sm
               after:transition-transform after:duration-200
               peer-checked:after:translate-x-5"
    ></span>

    @if ($label || $description)
        <span class="flex flex-col gap-0.5">
            @if ($label)
                <span class="text-sm font-semibold text-slate-700">
                    {{ $label }}
                </span>
            @endif

            @if ($description)
                <span class="text-xs text-slate-500">
                    {{ $description }}
                </span>
            @endif
        </span>
    @endif
</label>
