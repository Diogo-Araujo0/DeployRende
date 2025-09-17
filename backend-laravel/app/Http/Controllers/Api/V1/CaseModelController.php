<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CaseModel;
use App\Http\Requests\StoreCaseModelRequest;
use App\Http\Requests\UpdateCaseModelRequest;
use App\Http\Resources\CaseModelResource;

/**
 * @group Modelos de Caso
 * Endpoints para gestão de modelos de casos clínicos (listar, criar, ver, atualizar, remover).
 */
class CaseModelController extends Controller
{
    /**
     * Listar todos os modelos de casos
     *
     * Retorna a lista de modelos de casos disponíveis.
     */
    public function index(Request $request)
    {
        $requestedLocale = $request->query('lang', 'en');
        $items = CaseModel::query()
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return CaseModelResource::collection($items)->toArray($request);
    }

    /**
     * Criar um novo modelo de caso
     *
     * Cria um novo modelo de caso na base de dados.
     *
     * @bodyParam name string required Nome do modelo de caso.
     * @bodyParam description string Descrição do modelo.
     */
    public function store(StoreCaseModelRequest $request)
    {
        $caseModel = CaseModel::create($request->validated());
        return new CaseModelResource($caseModel);
    }

    /**
     * Ver detalhes de um modelo de caso
     *
     * Retorna os detalhes de um modelo de caso específico pelo ID.
     *
     * @urlParam id integer required ID do modelo de caso.
     */
    public function show(string $id)
    {
        $caseModel = CaseModel::findOrFail($id);
        return new CaseModelResource($caseModel);
    }

    /**
     * Atualizar um modelo de caso
     *
     * Atualiza os dados de um modelo de caso existente.
     *
     * @urlParam id integer required ID do modelo de caso.
     * @bodyParam name string Nome do modelo de caso.
     * @bodyParam description string Descrição do modelo.
     */
    public function update(UpdateCaseModelRequest $request, string $id)
    {
        $caseModel = CaseModel::findOrFail($id);
        $caseModel->update($request->validated());
        return new CaseModelResource($caseModel);
    }

    /**
     * Remover um modelo de caso
     *
     * Remove um modelo de caso da base de dados pelo ID.
     *
     * @urlParam id integer required ID do modelo de caso.
     */
    public function destroy(string $id)
    {
        $caseModel = CaseModel::findOrFail($id);
        $caseModel->delete();
        return response()->json(null, 204);
    }

    /**
     * Listar casos por especialidade
     *
     * Retorna a lista de casos filtrada por especialidade.
     *
     * @queryParam specialty_id integer required Filtrar casos por especialidade.
     * @response 200 [{...}]
     */
    public function bySpecialty(Request $request)
    {
        $request->validate(['specialty_id' => 'required|integer|exists:specialties,id']);
        $requestedLocale = $request->query('lang', 'en');
        $cases = \App\Models\CaseModel::where('specialty_id', $request->input('specialty_id'))
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return response()->json(['cases' => CaseModelResource::collection($cases)]);
    }
}
