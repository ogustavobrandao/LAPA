@props([
    'accent' => true,
    'accentClass' => 'bg-emerald-700',
    'maxWidth' => 'max-w-full',
])

<div @class([
    'mx-auto w-full',
    $maxWidth => $maxWidth,
])>
    <div {{ $attributes->class([
        'overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm',
    ]) }}>
        @if ($accent)
            <div class="h-1.5 w-full {{ $accentClass }}"></div>
        @endif

        {{ $slot }}
    </div>
</div>
