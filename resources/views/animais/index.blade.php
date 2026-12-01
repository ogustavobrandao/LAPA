@extends('layouts.app')

@section('titulo', 'Gerenciar Animais')
@section('content')

    <x-ui.section>
        <x-ui.page-header title="Gerenciar Animais"
            description="Gerencie os animais disponíveis." :action="route('animais.create')"
            action-label="Novo animal" action-icon="fa-solid fa-plus" />

        <x-ui.search-filter :action="route('animais.index')" search-name="filter[nome]" :search-value="request('filter.nome')" search-label="Animal"
            placeholder="Buscar animal...">
        </x-ui.search-filter>

        <x-ui.table>
            <x-ui.table.head>
                <x-ui.table.row>
                    <x-ui.table.th>Animal</x-ui.table.th>
                    <x-ui.table.th :align="'center'">Ações</x-ui.table.th>
                </x-ui.table.row>
            </x-ui.table.head>
            <x-ui.table.body>
                @forelse ($animais as $animal)
                    <x-ui.table.row>
                        <x-ui.table.td>
                            <div class="flex items-center gap-3">
                                @if ($animal->imagem_path)
                                    <img src="{{ asset('storage/' . $animal->imagem_path) }}"
                                        alt="{{ $animal->nome }}" class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                @else
                                    <div
                                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-cube text-xl"></i>
                                    </div>
                                @endif
                                <div class="min-w-0 max-w-48">
                                    <p class="font-semibold text-slate-900">
                                        {{ $animal->nome }}
                                    </p>
                                    <p class="mt-1 truncate text-xs text-slate-500" title="{{ $animal->nome_cientifico }}">
                                        {{ $animal->nome_cientifico }}
                                    </p>
                                </div>
                            </div>
                        </x-ui.table.td>
                        <x-ui.table.td :align="'center'">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Editar --}}
                                <a href="{{ route('animais.edit', ['animal' => $animal->slug]) }}"
                                    title="Editar modelo" aria-label="Editar {{ $animal->nome }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                {{-- Excluir --}}
                                <x-ui.delete-button :action="route('animais.destroy', $animal)" :name="$animal->nome" title="Excluir animal?"
                                    message="O animal será excluído permanentemente."
                                    button-text="Excluir animal" />
                            </div>
                        </x-ui.table.td>
                    </x-ui.table.row>

                @empty
                    <x-ui.table.empty :colspan="2" title="Nenhum animal cadastrado"
                        description="Os animais cadastrados aparecerão aqui." icon="fa fa-paw" />
                @endforelse
            </x-ui.table.body>

            @if ($animais->hasPages())
                <x-slot:footer>
                    {{ $animais->links('pagination::tailwind') }}
                </x-slot:footer>
            @endif
        </x-ui.table>

        <x-ui.confirm-delete />
    </x-ui.section>

@endsection
