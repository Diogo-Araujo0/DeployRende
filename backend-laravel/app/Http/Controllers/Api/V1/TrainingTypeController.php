<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrainingType;
use App\Http\Requests\StoreTrainingTypeRequest;
use App\Http\Requests\UpdateTrainingTypeRequest;
use App\Http\Resources\TrainingTypeResource;
use App\Traits\HasLocalizationHelper;

/**
 * @group Training Types
 * Endpoints para gestão de tipos de treino (listar, criar, ver, atualizar, remover).
 */
class TrainingTypeController extends Controller
{
    use HasLocalizationHelper;
    /**
     * Listar todos os tipos de treino
     *
     * Retorna a lista de todos os tipos de treino disponíveis.
     */
    public function index(Request $request)
    {
        $requestedLocale = $request->query('lang', 'en');
        $items = TrainingType::query()
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return TrainingTypeResource::collection($items)->toArray($request);
    }

    /**
     * Listar tipos de treino por profissãop
     *
     * Retorna a lista de tipos de treino filtrada por profissão.
     *
     * @queryParam profession_id integer required Filtrar tipos de treino por profissão.
     * @response 200 {"description": "Choose your preferred preparation format:", "training_types": [{...}]}
     */
    public function byProfession(Request $request)
    {
        $request->validate(['profession_id' => 'required|integer|exists:professions,id']);
        $requestedLocale = $request->query('lang', 'en');
        $trainingTypes = TrainingType::where('profession_id', $request->input('profession_id'))
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return response()->json([
            'description' => $this->getLocalizedText('ChoosePreparationFormatDescription', $requestedLocale, 'Choose your preferred preparation format:'),
            'training_types' => TrainingTypeResource::collection($trainingTypes),
        ]);
    }

    /**
     * Criar um novo tipo de treino
     *
     * Cria um novo tipo de treino na base de dados.
     *
     * @bodyParam name string required Nome do tipo de treino.
     * @bodyParam profession_id integer required ID da profissão associada.
     */
    public function store(StoreTrainingTypeRequest $request)
    {
        $trainingType = TrainingType::create($request->validated());
        return new TrainingTypeResource($trainingType);
    }

    /**
     * Ver detalhes de um tipo de treino
     *
     * Retorna os detalhes de um tipo de treino específico pelo ID.
     *
     * @urlParam id integer required ID do tipo de treino.
     */
    public function show(string $id)
    {
        $trainingType = TrainingType::findOrFail($id);
        return new TrainingTypeResource($trainingType);
    }

    /**
     * Atualizar um tipo de treino
     *
     * Atualiza os dados de um tipo de treino existente.
     *
     * @urlParam id integer required ID do tipo de treino.
     * @bodyParam name string Nome do tipo de treino.
     * @bodyParam profession_id integer ID da profissão associada.
     */
    public function update(UpdateTrainingTypeRequest $request, string $id)
    {
        $trainingType = TrainingType::findOrFail($id);
        $trainingType->update($request->validated());
        return new TrainingTypeResource($trainingType);
    }

    /**
     * Remover um tipo de treino
     *
     * Remove um tipo de treino da base de dados pelo ID.
     *
     * @urlParam id integer required ID do tipo de treino.
     */
    public function destroy(string $id)
    {
        $trainingType = TrainingType::findOrFail($id);
        $trainingType->delete();
        return response()->json(null, 204);
    }
}
