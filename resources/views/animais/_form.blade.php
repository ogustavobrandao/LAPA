<x-ui.surface.section title="Informações do animal">
    <div class="max-w-2/4">
        <x-ui.field name="arquivo" label="Imagem do animal">
            <x-ui.file-upload
                name="arquivo"
                accept="image/jpeg,image/png"
                icon="fa-regular fa-image"
                :current-file="isset($animal) && $animal->imagem_path
                    ? basename($animal->imagem_path)
                    : null"
                :preview-url="isset($animal) && $animal->imagem_path
                    ? asset('storage/' . $animal->imagem_path)
                    : null"
                title="Selecione uma imagem"
                hint="PNG, JPG (máx. 5 MB)"
            />
        </x-ui.field>
    </div>
    <div class="grid grid-cols-2 gap-5">
        <div>
            <x-ui.field name="nome" label="Nome do animal" required>
                <x-ui.input name="nome" value="{{ old('nome', $animal->nome ?? '')  }}" placeholder="Escreva aqui o nome popular do animal"/>
            </x-ui.field>
        </div>
        <div>
            <x-ui.field name="nome_cientifico" label="Nome científico" required>
                <x-ui.input name="nome_cientifico" value="{{ old('nome_cientifico', $animal->nome_cientifico ?? '') }}" placeholder="Escreva aqui o nome científico do animal"/>
            </x-ui.field>
        </div>
    </div>

    <x-ui.field name="descricao" label="Descrição">
        <x-ui.textarea name="descricao" value="{{ old('descricao', $animal->descricao ?? '') }}" placeholder="Escreva aqui descrição sobre o animal"/>
    </x-ui.field>
</x-ui.surface.section>

