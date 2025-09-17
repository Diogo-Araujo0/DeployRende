<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ClinicalScene;
use Illuminate\Http\Request;

class ClinicalSceneController extends Controller
{
    /**
     * Listar clinical scenes com tradução por locale.
     *
     * @queryParam lang string Locale solicitado. Example: pt
     * @response 200 {"locale_requested":"pt","scenes":[{"id":1,"scene_id":"office","name":"Consultório Médico","description":"Consultório padrão...","locale_used":"pt"}]}
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'lang' => 'nullable|string|max:10',
        ]);

        $requestedLocale = $validated['lang'] ?? 'en';

        $scenes = ClinicalScene::query()
            ->where('enabled', true)
            ->whereHas('translations', function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            })
            ->with(['translations' => function ($q) use ($requestedLocale) {
                $q->where('locale', $requestedLocale);
            }])
            ->get();

        $data = $scenes->map(function (ClinicalScene $s) use ($requestedLocale) {
            $t = $s->translateStrict($requestedLocale);
            return [
                'id' => $s->id,
                'scene_id' => $s->scene_id,
                'name' => $t['name'],
                'description' => $t['description'],
                'locale_used' => $t['locale_used'],
            ];
        });

        return response()->json([
            'locale_requested' => $requestedLocale,
            'scenes' => $data,
        ]);
    }
}
