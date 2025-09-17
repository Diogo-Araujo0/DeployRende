<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CaseType;
use App\Http\Requests\StoreCaseTypeRequest;
use App\Http\Requests\UpdateCaseTypeRequest;
use App\Http\Resources\CaseTypeResource;
use App\Traits\HasLocalizationHelper;

/**
 * @group Tipos de Caso
 * Endpoints para gestão de tipos de casos clínicos (listar, criar, ver, atualizar, remover).
 */
class CaseTypeController extends Controller
{
    use HasLocalizationHelper;
    /**
     * Listar todos os tipos de casos
     *
     * Retorna a lista de tipos de casos disponíveis.
     */
    public function index(Request $request)
    {
        $requestedLocale = $request->query('lang', 'en');
        $items = CaseType::query()
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return CaseTypeResource::collection($items)->toArray($request);
    }

    /**
     * Criar um novo tipo de caso
     *
     * Cria um novo tipo de caso na base de dados.
     *
     * @bodyParam name string required Nome do tipo de caso.
     * @bodyParam description string Descrição do tipo.
     */
    public function store(StoreCaseTypeRequest $request)
    {
        $caseType = CaseType::create($request->validated());
        return new CaseTypeResource($caseType);
    }

    /**
     * Ver detalhes de um tipo de caso
     *
     * Retorna os detalhes de um tipo de caso específico pelo ID.
     *
     * @urlParam id integer required ID do tipo de caso.
     */
    public function show(string $id)
    {
        $caseType = CaseType::findOrFail($id);
        return new CaseTypeResource($caseType);
    }

    /**
     * Atualizar um tipo de caso
     *
     * Atualiza os dados de um tipo de caso existente.
     *
     * @urlParam id integer required ID do tipo de caso.
     * @bodyParam name string Nome do tipo de caso.
     * @bodyParam description string Descrição do tipo.
     */
    public function update(UpdateCaseTypeRequest $request, string $id)
    {
        $caseType = CaseType::findOrFail($id);
        $caseType->update($request->validated());
        return new CaseTypeResource($caseType);
    }

    /**
     * Remover um tipo de caso
     *
     * Remove um tipo de caso da base de dados pelo ID.
     *
     * @urlParam id integer required ID do tipo de caso.
     */
    public function destroy(string $id)
    {
        $caseType = CaseType::findOrFail($id);
        $caseType->delete();
        return response()->json(null, 204);
    }

    /**
     * Listar tipos de caso por tipo de treino
     *
     * Retorna a lista de tipos de caso filtrada por tipo de treino.
     *
     * @queryParam training_type_id integer required Filtrar tipos de caso por tipo de treino.
     * @response 200 {"description": "Choose the skill you want to focus on:", "case_types": [{...}]}
     */
    public function byTrainingType(Request $request)
    {
        $request->validate(['training_type_id' => 'required|integer|exists:training_types,id']);
        $requestedLocale = $request->query('lang', 'en');
        $caseTypes = CaseType::where('training_type_id', $request->input('training_type_id'))
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return response()->json([
            'description' => $this->getLocalizedText('ChooseSkillFocusDescription', $requestedLocale, 'Choose the skill you want to focus on:'),
            'case_types' => CaseTypeResource::collection($caseTypes),
        ]);
    }
}
