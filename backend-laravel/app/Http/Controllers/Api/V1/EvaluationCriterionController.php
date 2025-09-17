<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EvaluationCriterion;
use App\Http\Requests\StoreEvaluationCriterionRequest;
use App\Http\Requests\UpdateEvaluationCriterionRequest;
use App\Http\Resources\EvaluationCriterionResource;

/**
 * @group Critérios de Avaliação
 * Endpoints para gestão de critérios de avaliação (listar, criar, ver, atualizar, remover).
 */
class EvaluationCriterionController extends Controller
{
    /**
     * Listar todos os critérios de avaliação
     *
     * Retorna a lista de critérios de avaliação disponíveis.
     */
    public function index(Request $request)
    {
        $requestedLocale = $request->query('lang', 'en');
        $items = EvaluationCriterion::query()
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return EvaluationCriterionResource::collection($items);
    }

    /**
     * Criar um novo critério de avaliação
     *
     * Cria um novo critério de avaliação na base de dados.
     *
     * @bodyParam name string required Nome do critério de avaliação.
     * @bodyParam description string Descrição do critério.
     */
    public function store(StoreEvaluationCriterionRequest $request)
    {
        $evaluationCriterion = EvaluationCriterion::create($request->validated());
        return new EvaluationCriterionResource($evaluationCriterion);
    }

    /**
     * Ver detalhes de um critério de avaliação
     *
     * Retorna os detalhes de um critério de avaliação específico pelo ID.
     *
     * @urlParam id integer required ID do critério de avaliação.
     */
    public function show(string $id)
    {
        $evaluationCriterion = EvaluationCriterion::findOrFail($id);
        return new EvaluationCriterionResource($evaluationCriterion);
    }

    /**
     * Atualizar um critério de avaliação
     *
     * Atualiza os dados de um critério de avaliação existente.
     *
     * @urlParam id integer required ID do critério de avaliação.
     * @bodyParam name string Nome do critério de avaliação.
     * @bodyParam description string Descrição do critério.
     */
    public function update(UpdateEvaluationCriterionRequest $request, string $id)
    {
        $evaluationCriterion = EvaluationCriterion::findOrFail($id);
        $evaluationCriterion->update($request->validated());
        return new EvaluationCriterionResource($evaluationCriterion);
    }

    /**
     * Remover um critério de avaliação
     *
     * Remove um critério de avaliação da base de dados pelo ID.
     *
     * @urlParam id integer required ID do critério de avaliação.
     */
    public function destroy(string $id)
    {
        $evaluationCriterion = EvaluationCriterion::findOrFail($id);
        $evaluationCriterion->delete();
        return response()->json(null, 204);
    }
}
