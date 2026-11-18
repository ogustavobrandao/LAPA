<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderModelos3DRequest;
use App\Http\Requests\StoreModelos3DRequest;
use App\Http\Requests\UpdateModelos3DRequest;
use App\Models\Animal;
use App\Models\Area;
use App\Models\ModeloAnatomico3D;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class Modelo3DController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $animais = Animal::whereHas('modelos3D', function ($query) {
                $query->where('ativo', true)->orderBy('ordem');
            })
            ->get();

        return view('modelos-3d.index', compact('animais'));
    }

    public function porAnimal(Animal $animal)
    {
        $modelos = $animal->modelos3D()
            ->where('ativo', true)
            ->orderBy('ordem')
            ->paginate(12);

        return view(
            'modelos-3d.por-animal',
            compact('animal', 'modelos')
        );
    }

    public function indexManage()
    {
        $modelos = QueryBuilder::for(ModeloAnatomico3D::class)
            ->allowedFilters(
                AllowedFilter::partial('titulo'),
                AllowedFilter::exact('animal_id'),
                AllowedFilter::exact('ativo'),
            )
            ->orderBy('ordem')
            ->paginate(15)
            ->withQueryString();

        $animais = Animal::whereHas('modelos3D')
            ->orderBy('nome')
            ->get();

        return view('modelos-3d.management.index', compact('modelos', 'animais'));
    }

    public function manage(?Animal $animal = null, ?ModeloAnatomico3D $modelo = null)
    {
        $animais = Animal::all();
        $modelos = $animal ? $animal->modelos3D()->orderBy('ordem')->get() : collect();
        $modelo = $modelo ? $modelo->load('animal') : null;

        return view('modelos-3d.management.manage', [
            'animais' => $animais,
            'animal_escolhido' => $animal,
            'modelos' => $modelos,
            'modelo' => $modelo,
        ]);
    }

    public function reorder(ReorderModelos3DRequest $request)
    {
        $modelos = $request->validated('modelos');

        DB::transaction(function () use ($modelos) {
            foreach ($modelos as $index => $id) {
                ModeloAnatomico3D::whereKey($id)->update([
                    'ordem' => $index + 1,
                ]);
            }
        });

        return back()->with('success', 'Ordenação atualizada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ModeloAnatomico3d $modelo)
    {
        $modelos = ModeloAnatomico3D::where('animal_id', $modelo->animal_id)
            ->where('ativo', true)
            ->orderBy('ordem')
            ->get();

        return view('modelos-3d.show', compact('modelo', 'modelos'));
    }

    public function store(Animal $animal, StoreModelos3DRequest $request)
    {
        $data = $request->validated();

        $arquivo = null;
        $preview = null;
        $nome = Str::slug($request->titulo) . '-' . Str::random(8);

        try {
            $arquivo = $request->file('arquivo')->storeAs("modelos_3d/{$animal->id}", "{$nome}.glb", 'public');
            $preview = $request->file('preview_image')->storeAs("modelos_3d/{$animal->id}", "{$nome}.{$request->file('preview_image')->extension()}", 'public');

            $ordem = $animal->modelos3D()->max('ordem') + 1;

            DB::transaction(function () use ($data, $arquivo, $preview, $animal, $ordem) {
                ModeloAnatomico3D::create([
                    'titulo' => $data['titulo'],
                    'descricao' => $data['descricao'] ?? null,
                    'arquivo_path' => $arquivo,
                    'preview_image_path' => $preview,
                    'ativo' => $data['ativo'],
                    'ordem' => $ordem,
                    'animal_id' => $animal->id,
                    'area_id' => Area::where('slug', 'anatomia')->firstOrFail()->id,
                ]);
            });

            return redirect()
                ->back()
                ->with('success', 'Modelo anatômico cadastrado com sucesso.');

        } catch (\Throwable $e) {
            if ($arquivo) {
                Storage::disk('public')->delete($arquivo);
            }

            if ($preview) {
                Storage::disk('public')->delete($preview);
            }

            throw $e;
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateModelos3DRequest $request, ModeloAnatomico3d $modelo)
    {
        $data = $request->safe()->except(['arquivo', 'preview_image']);

        $arquivos_novos = [];
        $arquivos_antigos = [];
        $nome = Str::slug($request->titulo) . '-' . Str::random(8);
        $modelo->load('animal');

        try {
            if ($request->hasFile('arquivo')) {
                $arquivos_antigos[] = $modelo->arquivo_path;

                $data['arquivo_path'] = $request->file('arquivo')->storeAs("modelos_3d/{$modelo->animal->id}", "{$nome}.glb", 'public');

                if ($data['arquivo_path'] === false) {
                    throw new \RuntimeException('Falha ao armazenar o modelo 3D.');
                }

                $arquivos_novos[] = $data['arquivo_path'];
            }

            if ($request->hasFile('preview_image')) {
                $arquivos_antigos[] = $modelo->preview_image_path;

                $data['preview_image_path'] = $request->file('preview_image')->storeAs("modelos_3d/{$modelo->animal->id}", "{$nome}.{$request->file('preview_image')->extension()}", 'public');

                if ($data['preview_image_path'] === false) {
                    throw new \RuntimeException('Falha ao armazenar a imagem.');
                }

                $arquivos_novos[] = $data['preview_image_path'];
            }

            DB::transaction(function () use ($modelo, $data) {
                $modelo->update([
                    ...$data,
                    'area_id' => Area::where('slug', 'anatomia')->firstOrFail()->id,
                ]);
            });

            Storage::disk('public')->delete(
                array_filter($arquivos_antigos)
            );

            return redirect()
                ->route('modelos-3d.manage', [
                    'animal' => $modelo->animal->slug,
                    'modelo' => $modelo->slug,
                ])
                ->with('success', 'Modelo anatômico atualizado com sucesso.');

        } catch (\Throwable $e) {
            Storage::disk('public')->delete($arquivos_novos);

            throw $e;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ModeloAnatomico3d $modelo)
    {
        $arquivos = array_filter([
            $modelo->arquivo_path,
            $modelo->preview_image_path,
        ]);

        DB::transaction(function () use ($modelo) {
            $animal_id = $modelo->animal_id;
            $ordem = $modelo->ordem;

            $modelo->delete();

            ModeloAnatomico3D::where('animal_id', $animal_id)
                ->where('ordem', '>', $ordem)
                ->decrement('ordem');
        });

        try {
            Storage::disk('public')->delete($arquivos);
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Modelo anatômico excluído com sucesso.');
    }
}
