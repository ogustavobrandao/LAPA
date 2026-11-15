@extends('layouts.app')

@section('titulo', 'Gerenciar Modelos 3D')
@section('content')

    <x-ui.section>
        <x-ui.page-header title="Gerenciar Modelos 3D"
            description="Gerencie os modelos anatômicos tridimensionais disponíveis por animal." :action="route('modelos-3d.manage')"
            action-label="Novo modelo" action-icon="fa-solid fa-plus" />

        <x-ui.search-filter :action="route('modelos-3d.manage.index')" search-name="filter[titulo]" :search-value="request('filter.titulo')" search-label="Modelo anatômico"
            placeholder="Buscar modelo anatômico...">
            <x-slot:filters>
                <div class="min-w-44">
                    <label for="filter-animal" class="mb-2 block text-sm font-medium text-slate-700">
                        Animal
                    </label>

                    <div class="relative">
                        <select id="filter-animal" name="filter[animal_id]"
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white
                       py-2.5 pl-4 pr-10 text-sm text-slate-700 outline-none
                       transition hover:border-slate-400
                       focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Todos os animais</option>

                            @foreach ($animais as $animal)
                                <option value="{{ $animal->id }}" @selected(request('filter.animal_id') == $animal->id)>
                                    {{ $animal->nome }}
                                </option>
                            @endforeach
                        </select>

                        <i class="fa-solid fa-chevron-down pointer-events-none
                       absolute right-3.5 top-1/2 -translate-y-1/2
                       text-xs text-slate-400"
                            aria-hidden="true"></i>
                    </div>
                </div>

                <div class="min-w-36">
                    <label for="filter-status" class="mb-2 block text-sm font-medium text-slate-700">
                        Status
                    </label>

                    <div class="relative">
                        <select id="filter-status" name="filter[ativo]"
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white
                       py-2.5 pl-4 pr-10 text-sm text-slate-700 outline-none
                       transition hover:border-slate-400
                       focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Todos os status</option>

                            <option value="1" @selected(request('filter.ativo') === '1')>
                                Ativo
                            </option>

                            <option value="0" @selected(request('filter.ativo') === '0')>
                                Inativo
                            </option>
                        </select>

                        <i class="fa-solid fa-chevron-down pointer-events-none
                       absolute right-3.5 top-1/2 -translate-y-1/2
                       text-xs text-slate-400"
                            aria-hidden="true"></i>
                    </div>
                </div>
            </x-slot:filters>
        </x-ui.search-filter>

        <x-ui.table title="Modelos 3D" subtitle="Gerencie os modelos anatômicos tridimensionais disponíveis."
            :count="$modelos->total()">
            <x-ui.table.head>
                <x-ui.table.row>
                    <x-ui.table.th>Modelo</x-ui.table.th>
                    <x-ui.table.th>Espécie</x-ui.table.th>
                    <x-ui.table.th>Arquivo</x-ui.table.th>
                    <x-ui.table.th>Status</x-ui.table.th>
                    <x-ui.table.th :align="'center'">Ações</x-ui.table.th>
                </x-ui.table.row>
            </x-ui.table.head>
            <x-ui.table.body>
                @forelse ($modelos as $modelo)
                    <x-ui.table.row>
                        <x-ui.table.td>
                            <div class="flex items-center gap-3">
                                @if ($modelo->preview_image_path)
                                    <img src="{{ asset('storage/' . $modelo->preview_image_path) }}"
                                        alt="{{ $modelo->titulo }}" class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                @else
                                    <div
                                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-cube text-xl"></i>
                                    </div>
                                @endif
                                <div class="min-w-0 max-w-48">
                                    <p class="font-semibold text-slate-900">
                                        {{ $modelo->titulo }}
                                    </p>
                                    <p class="mt-1 truncate text-xs text-slate-500" title="{{ $modelo->slug }}">
                                        {{ $modelo->slug }}
                                    </p>
                                </div>
                            </div>

                        </x-ui.table.td>
                        <x-ui.table.td>
                            <div>
                                <p class="font-medium text-slate-900">
                                    {{ $modelo->animal->nome }}
                                </p>

                                <p class="mt-1 text-xs italic text-slate-500">
                                    {{ $modelo->animal->nome_cientifico }}
                                </p>
                            </div>
                        </x-ui.table.td>
                        <x-ui.table.td>
                            <div class="flex items-start gap-2">
                                <i class="fa-regular fa-file mt-1 text-lg text-slate-500"></i>

                                <div class="min-w-0">
                                    <p class="truncate text-sm text-slate-600"
                                        title="{{ basename($modelo->arquivo_path) }}">
                                        {{ basename($modelo->arquivo_path) }}
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        {{ str_replace('.', ',', \Illuminate\Support\Number::fileSize(Storage::disk('public')->size($modelo->arquivo_path))) }}
                                    </p>
                                </div>
                            </div>
                        </x-ui.table.td>
                        <x-ui.table.td>
                            <span @class([
                                'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium',
                                'bg-emerald-50 text-emerald-700' => $modelo->ativo,
                                'bg-slate-100 text-slate-600' => !$modelo->ativo,
                            ])>
                                <span @class([
                                    'h-1.5 w-1.5 rounded-full',
                                    'bg-emerald-600' => $modelo->ativo,
                                    'bg-slate-400' => !$modelo->ativo,
                                ])></span>

                                {{ $modelo->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </x-ui.table.td>
                        <x-ui.table.td :align="'center'">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Visualizar --}}
                                <a href="{{ route('modelos-3d.show', $modelo->slug) }}" rel="noopener noreferrer"
                                    title="Visualizar modelo" aria-label="Visualizar {{ $modelo->titulo }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                                    <i class="fa-regular fa-eye"></i>
                                </a>

                                {{-- Editar --}}
                                <a href="{{ route('modelos-3d.manage', ['animal' => $modelo->animal->slug, 'modelo' => $modelo->slug]) }}"
                                    title="Editar modelo" aria-label="Editar {{ $modelo->titulo }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                {{-- Excluir --}}
                                <x-ui.delete-button :action="route('modelos-3d.destroy', $modelo)" :name="$modelo->titulo" title="Excluir modelo 3D?"
                                    message="O modelo anatômico e seus arquivos associados serão removidos permanentemente."
                                    button-text="Excluir modelo" />
                            </div>
                        </x-ui.table.td>
                    </x-ui.table.row>

                @empty
                    <x-ui.table.empty :colspan="5" title="Nenhum modelo 3D cadastrado"
                        description="Os modelos 3D cadastrados aparecerão aqui." icon="fa-solid fa-cube" />
                @endforelse
            </x-ui.table.body>

            @if ($modelos->hasPages())
                <x-slot:footer>
                    {{ $modelos->links('pagination::tailwind') }}
                </x-slot:footer>
            @endif
        </x-ui.table>

        <x-ui.confirm-delete />
    </x-ui.section>

@endsection
