<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profession;
use App\Http\Requests\StoreProfessionRequest;
use App\Http\Requests\UpdateProfessionRequest;
use App\Http\Resources\ProfessionResource;
use App\Http\Resources\ProfessionListResource;

/**
 * @group Professions
 * Endpoints para gestão de profissões (listar, criar, ver, atualizar, remover).
 */
class ProfessionController extends Controller
{
    /**
     * Listar todas as profissões
     *
     * Retorna a lista de profissões disponíveis para seleção no menu inicial.
     *
     * @response 200 {"description": "Select your professional area to proceed:", "professions": [{"id": 1, "name": "Medical", ...}]}
     */
    public function index(Request $request)
    {
        $requestedLocale = $request->query('lang', 'en');
        $query = Profession::query()
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }]);
        return new ProfessionListResource($query->get());
    }

    /**
     * Criar uma nova profissão
     *
     * Cria uma nova profissão na base de dados.
     *
     * @bodyParam name string required Nome da profissão.
     * @bodyParam enabled boolean required Se está ativa.
     * @bodyParam icon string Ícone associado.
     */
    public function store(StoreProfessionRequest $request)
    {
        $profession = Profession::create($request->validated());
        return new ProfessionResource($profession);
    }

    /**
     * Ver detalhes de uma profissão
     *
     * Retorna os detalhes de uma profissão específica pelo ID.
     *
     * @urlParam id integer required ID da profissão.
     */
    public function show(string $id)
    {
        $profession = Profession::findOrFail($id);
        return new ProfessionResource($profession);
    }

    /**
     * Atualizar uma profissão
     *
     * Atualiza os dados de uma profissão existente.
     *
     * @urlParam id integer required ID da profissão.
     * @bodyParam name string Nome da profissão.
     * @bodyParam enabled boolean Se está ativa.
     * @bodyParam icon string Ícone associado.
     */
    public function update(UpdateProfessionRequest $request, string $id)
    {
        $profession = Profession::findOrFail($id);
        $profession->update($request->validated());
        return new ProfessionResource($profession);
    }

    /**
     * Remover uma profissão
     *
     * Remove uma profissão da base de dados pelo ID.
     *
     * @urlParam id integer required ID da profissão.
     */
    public function destroy(string $id)
    {
        $profession = Profession::findOrFail($id);
        $profession->delete();
        return response()->json(null, 204);
    }
}
