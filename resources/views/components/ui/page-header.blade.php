
@props([
    'title',
    'description' => null,
    'action' => null,
    'actionLabel' => null,
    'actionIcon' => 'fa-solid fa-plus',
])

<header {{ $attributes->class(['mb-8']) }}>
    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
        <div class="min-w-0">
            <h1 class="text-[35px] font-semibold leading-[1.2] tracking-[-0.02em] text-slate-800 sm:text-[37px]">
                {{ $title }}
            </h1>

            @if ($description)
                <p class="max-w-3xl text-[15px] leading-6 text-slate-500">
                    {{ $description }}
                </p>
            @endif
        </div>

        @if (($action && $actionLabel) || isset($actions))
            <div class="flex shrink-0 flex-wrap items-center gap-3">

                @if ($action && $actionLabel)
                    <a
                        href="{{ $action }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900"
                    >
                        @if ($actionIcon)
                            <i class="{{ $actionIcon }}"></i>
                        @endif

                        {{ $actionLabel }}
                    </a>
                @endif

                @isset($actions)
                    {{ $actions }}
                @endisset

            </div>
        @endif
    </div>
</header>
