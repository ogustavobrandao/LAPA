@props([
    'action',
    'searchName' => 'filter[search]',
    'searchValue' => null,
    'searchLabel' => 'Pesquisar',
    'placeholder' => 'Pesquisar...',
    'showSearch' => true,
    'submitLabel' => 'Filtrar',
])

@php
    $searchId = 'search-' . md5($searchName);

    $hasFilters = collect(request()->input('filter', []))
        ->contains(fn ($value) => filled($value));
@endphp

<form
    action="{{ $action }}"
    method="GET"
    {{ $attributes->class([
        'mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm'
    ]) }}
>
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end">

        @if($showSearch)
            <div class="min-w-0 flex-1">
                <label
                    for="{{ $searchId }}"
                    class="mb-2 block text-sm font-medium text-slate-700"
                >
                    {{ $searchLabel }}
                </label>

                <div class="relative">
                    <i
                        class="fa-solid fa-magnifying-glass
                               pointer-events-none absolute left-3 top-1/2
                               -translate-y-1/2 text-slate-400"
                        aria-hidden="true"
                    ></i>

                    <input
                        type="search"
                        id="{{ $searchId }}"
                        name="{{ $searchName }}"
                        value="{{ $searchValue }}"
                        placeholder="{{ $placeholder }}"
                        class="w-full rounded-lg border border-slate-200
                               py-2.5 pl-10 pr-3 text-sm text-slate-700
                               outline-none transition
                               focus:border-emerald-600
                               focus:ring-2 focus:ring-emerald-100"
                    >
                </div>
            </div>
        @endif

        @isset($filters)
            <div class="flex flex-wrap items-end gap-3">
                {{ $filters }}
            </div>
        @endisset

        <div class="flex items-center gap-2">
            <button
                type="submit"
                class="inline-flex h-[42px] items-center justify-center
                       gap-2 whitespace-nowrap rounded-lg bg-emerald-800
                       px-4 text-sm font-semibold text-white cursor-pointer transition
                       hover:bg-emerald-900
                       focus-visible:outline-2
                       focus-visible:outline-offset-2
                       focus-visible:outline-emerald-700"
            >
                <i
                    class="fa-solid fa-filter"
                    aria-hidden="true"
                ></i>

                {{ $submitLabel }}
            </button>

            @if($hasFilters)
                <a
                    href="{{ $action }}"
                    title="Limpar filtros"
                    aria-label="Limpar filtros"
                    class="inline-flex h-[42px] w-[42px] shrink-0
                           items-center justify-center rounded-lg
                           border border-slate-200 text-slate-600
                           transition hover:border-slate-300
                           hover:bg-slate-50
                           focus-visible:outline-2
                           focus-visible:outline-offset-2
                           focus-visible:outline-emerald-700"
                >
                    <i
                        class="fa-solid fa-rotate-left"
                        aria-hidden="true"
                    ></i>
                </a>
            @endif
        </div>
    </div>
</form>
