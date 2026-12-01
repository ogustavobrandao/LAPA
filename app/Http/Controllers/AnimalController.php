<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnimalRequest;
use App\Http\Requests\UpdateAnimalRequest;
use App\Models\Animal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Support\Str;


class AnimalController extends Controller
{
    public function index()
    {
        $animais = QueryBuilder::for(Animal::class)
            ->allowedFilters(
                AllowedFilter::partial('nome'),
                AllowedFilter::partial('nome_cientifico'),
            )
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return view('animais.index', compact('animais'));
    }

    public function create()
    {
        return view('animais.create');
    }

    public function store(StoreAnimalRequest $request)
    {
        $data = $request->safe()->except(['arquivo']);

        $imagem_path = null;

        try {
            $animal = DB::transaction(function () use ($data) {
                return Animal::create([
                    'nome' => $data['nome'],
                    'nome_cientifico' => $data['nome_cientifico'],
                    'descricao' => $data['descricao'] ?? null,
                ]);
            });

            $nome = Str::slug($data['nome']) . '-' . Str::random(8);
            if($request->hasFile('arquivo')){
                $imagem_path = $request->file('arquivo')->storeAs("animais/{$animal->id}", "{$nome}.{$request->file('arquivo')->extension()}", 'public');

                $animal->update(['imagem_path' => $imagem_path]);
            }


            return redirect()
                ->route('animais.index')
                ->with('success', 'Animal cadastrado com sucesso.');

        } catch (\Throwable $e) {

            if ($imagem_path) {
                Storage::disk('public')->delete($imagem_path);
            }

            throw $e;
        }
    }

    public function edit(Animal $animal)
    {
        return view('animais.edit', ['animal' => $animal]);
    }

    public function update(UpdateAnimalRequest $request, Animal $animal)
    {
        $data = $request->safe()->except(['arquivo']);

        $arquivo_antigo = null;
        $arquivo_novo = null;

        $nome = Str::slug($data['nome']) . '-' . Str::random(8);

        try {

            if ($request->hasFile('arquivo')) {
                $arquivo_antigo = $animal->imagem_path;

                $data['imagem_path'] = $request->file('arquivo')->storeAs("animais/{$animal->id}", "{$nome}.{$request->file('arquivo')->extension()}", 'public');

                if ($data['imagem_path'] === false) {
                    throw new \RuntimeException('Falha ao armazenar a imagem do animal.');
                }

                $arquivo_novo = $data['imagem_path'];
            }

            DB::transaction(function () use ($animal, $data) {
                $animal->update($data);
            });

            if($arquivo_novo){
                Storage::disk('public')->delete($arquivo_antigo);
            }


            return redirect()
                ->route('animais.edit', [
                    'animal' => $animal->slug,
                ])
                ->with('success', 'Animal atualizado com sucesso.');

        } catch (\Throwable $e) {
            Storage::disk('public')->delete($arquivo_novo);

            throw $e;
        }
    }

    public function destroy(Animal $animal)
    {
        $arquivo = $animal->imagem_path;

        if($animal->modelos3D()->exists()){
            return back()->with('error', 'Não é possivel deleter o animal, há modelos 3D vinculados a ele!');
        }

        if($animal->conteudos()->exists()){
            return back()->with('error', 'Não é possivel deleter o animal, há conteúdos vinculados a ele!');
        }

        $animal->delete();
        
        try {
            Storage::disk('public')->delete($arquivo);
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Animal excluído com sucesso.');
    }
}
