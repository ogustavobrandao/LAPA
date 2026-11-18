@extends('layouts.app')

@section('titulo', 'Gerenciar Modelos 3D')
@section('content')

    <x-ui.section >
        <x-ui.page-header
            title="Gerenciar Modelos 3D"
            description="Cadastre, edite e organize os modelos anatômicos associados a cada animal."
            :action="route('modelos-3d.manage.index')"
            action-label="Voltar à listagem"
            action-icon="fa-solid fa-arrow-left"
        />
            <x-ui.surface class="mt-6">
                <x-ui.surface.header title="Seleção de animal" description="Selecione um animal para gerenciar seus modelos anatômicos.">
                </x-ui.surface.header>

                <x-ui.surface.body>
                    <x-ui.field name="animal" label="Animais" required>
                        <x-ui.select name="animal" required placeholder="Selecione um animal" :disabled="(bool) $modelo" form="form-modelo-3d"
                                        :selected="$animal_escolhido ? route('modelos-3d.manage', ['animal' => $animal_escolhido->slug]) : null" onchange="if (this.value) window.location.href = this.value">
                            @foreach ($animais as $animal)
                                <x-ui.option :value="route('modelos-3d.manage', ['animal' => $animal->slug])">
                                    {{ $animal->nome }}
                                </x-ui.option>
                            @endforeach
                        </x-ui.select>
                    </x-ui.field>
                </x-ui.surface.body>

            </x-ui.surface>

        @include('modelos-3d.management.partials._form', $modelo ?? [])


        @include('modelos-3d.management.partials._list', ['modelos' => $modelos])

    </x-ui.section>
@endsection
