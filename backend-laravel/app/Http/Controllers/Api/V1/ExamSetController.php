<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExamSet;
use App\Http\Requests\StoreExamSetRequest;
use App\Http\Requests\UpdateExamSetRequest;
use App\Http\Resources\ExamSetResource;

/**
 * @group Exam Sets
 * Endpoints para gestão de conjuntos de exames (listar, criar, ver, atualizar, remover).
 */
class ExamSetController extends Controller
{
    /**
     * Listar todos os conjuntos de exames
     *
     * Retorna a lista de conjuntos de exames disponíveis.
     */
    public function index(Request $request)
    {
        $requestedLocale = $request->query('lang', 'en');
        $items = ExamSet::query()
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return ExamSetResource::collection($items);
    }

    /**
     * Criar um novo conjunto de exames
     *
     * Cria um novo conjunto de exames na base de dados.
     *
     * @bodyParam name string required Nome do conjunto de exames.
     * @bodyParam profession_id integer required ID da profissão associada.
     */
    public function store(StoreExamSetRequest $request)
    {
        $examSet = ExamSet::create($request->validated());
        return new ExamSetResource($examSet);
    }

    /**
     * Ver detalhes de um conjunto de exames
     *
     * Retorna os detalhes de um conjunto de exames específico pelo ID.
     *
     * @urlParam id integer required ID do conjunto de exames.
     */
    public function show(string $id)
    {
        $examSet = ExamSet::findOrFail($id);
        return new ExamSetResource($examSet);
    }

    /**
     * Atualizar um conjunto de exames
     *
     * Atualiza os dados de um conjunto de exames existente.
     *
     * @urlParam id integer required ID do conjunto de exames.
     * @bodyParam name string Nome do conjunto de exames.
     * @bodyParam profession_id integer ID da profissão associada.
     */
    public function update(UpdateExamSetRequest $request, string $id)
    {
        $examSet = ExamSet::findOrFail($id);
        $examSet->update($request->validated());
        return new ExamSetResource($examSet);
    }

    /**
     * Remover um conjunto de exames
     *
     * Remove um conjunto de exames da base de dados pelo ID.
     *
     * @urlParam id integer required ID do conjunto de exames.
     */
    public function destroy(string $id)
    {
        $examSet = ExamSet::findOrFail($id);
        $examSet->delete();
        return response()->json(null, 204);
    }
}
