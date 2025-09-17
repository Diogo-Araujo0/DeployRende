<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialty;
use App\Http\Requests\StoreSpecialtyRequest;
use App\Http\Requests\UpdateSpecialtyRequest;
use App\Http\Resources\SpecialtyResource;
use App\Models\CaseType;
use App\Traits\HasLocalizationHelper;

/**
 * @group Specialties
 * Endpoints para gestão de especialidades (listar, criar, ver, atualizar, remover).
 */
class SpecialtyController extends Controller
{
    use HasLocalizationHelper;
    /**
     * Listar todas as especialidades
     *
     * Retorna a lista de especialidades disponíveis.
     */
    public function index(Request $request)
    {
        $requestedLocale = $request->query('lang', 'en');
        $items = Specialty::query()
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return SpecialtyResource::collection($items)->toArray($request);
    }

    /**
     * Criar uma nova especialidade
     *
     * Cria uma nova especialidade na base de dados.
     *
     * @bodyParam name string required Nome da especialidade.
     * @bodyParam case_type_id integer required ID do tipo de caso associado.
     */
    public function store(StoreSpecialtyRequest $request)
    {
        $specialty = Specialty::create($request->validated());
        return new SpecialtyResource($specialty);
    }

    /**
     * Ver detalhes de uma especialidade
     *
     * Retorna os detalhes de uma especialidade específica pelo ID.
     *
     * @urlParam id integer required ID da especialidade.
     */
    public function show(string $id)
    {
        $specialty = Specialty::findOrFail($id);
        return new SpecialtyResource($specialty);
    }

    /**
     * Atualizar uma especialidade
     *
     * Atualiza os dados de uma especialidade existente.
     *
     * @urlParam id integer required ID da especialidade.
     * @bodyParam name string Nome da especialidade.
     * @bodyParam case_type_id integer ID do tipo de caso associado.
     */
    public function update(UpdateSpecialtyRequest $request, string $id)
    {
        $specialty = Specialty::findOrFail($id);
        $specialty->update($request->validated());
        return new SpecialtyResource($specialty);
    }

    /**
     * Remover uma especialidade
     *
     * Remove uma especialidade da base de dados pelo ID.
     *
     * @urlParam id integer required ID da especialidade.
     */
    public function destroy(string $id)
    {
        $specialty = Specialty::findOrFail($id);
        $specialty->delete();
        return response()->json(null, 204);
    }

    /**
     * Listar especialidades por tipo de caso
     *
     * Retorna a lista de especialidades filtrada por tipo de caso.
     *
     * @queryParam case_type_id integer required Filtrar especialidades por tipo de caso.
     * @response 200 {"description": "Select a specialty for 'nome do case_type' practice:", "specialties": [{...}]}
     */
    public function byCaseType(Request $request)
    {
        $request->validate(['case_type_id' => 'required|integer|exists:case_types,id']);
        $requestedLocale = $request->query('lang', 'en');
        $caseType = \App\Models\CaseType::with(['translations' => function ($q) use ($requestedLocale) {
            $q->where('locale', $requestedLocale);
        }])->findOrFail($request->input('case_type_id'));
        $t = method_exists($caseType, 'translateStrict')
            ? $caseType->translateStrict($requestedLocale)
            : ['name' => $caseType->name, 'locale_used' => null];
        $specialties = \App\Models\Specialty::where('case_type_id', $caseType->id)
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();
        return response()->json([
            'description' => $this->getLocalizedText('SelectSpecialtyDescription', $requestedLocale, 'Select a specialty for {0} practice:')
                            ? str_replace('{0}', ($t['name'] ?? ''), $this->getLocalizedText('SelectSpecialtyDescription', $requestedLocale, 'Select a specialty for {0} practice:'))
                            : 'Select a specialty for ' . ($t['name'] ?? '') . ' practice:',
            'specialties' => SpecialtyResource::collection($specialties),
        ]);
    }
}
