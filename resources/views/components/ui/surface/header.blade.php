@props([
    'title' => null,
    'description' => null,
    'border' => true,
])

@if($title || $description || $slot->isNotEmpty() || isset($aside))
    <div @class([
        'px-7 py-6',
        'border-b border-slate-200' => $border,
    ])>
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
                @if($title)
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                        {{ $title }}
                    </h2>
                @endif

                @if($description)
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $description }}
                    </p>
                @endif
            </div>

            @isset($aside)
                <div class="flex shrink-0 items-center gap-3">
                    {{ $aside }}
                </div>
            @endisset
        </div>

        @if($slot->isNotEmpty())
            <div class="mt-4">
                {{ $slot }}
            </div>
        @endif
    </div>
@endif
