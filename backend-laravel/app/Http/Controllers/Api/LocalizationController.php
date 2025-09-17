<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LocalizationController extends Controller
{

    /**
     * Download the complete CSV localization file
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function downloadStaticCsv(Request $request)
    {
        $csvPath = storage_path('app/localization/UIStrings_Static.csv');
        
        if (!file_exists($csvPath)) {
            return response()->json([
                'error' => 'Localization file not found',
                'message' => 'CSV localization file not found'
            ], 404);
        }
        
        return response()->download($csvPath, 'UIStrings_Static.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function downloadDynamicCsv(Request $request)
    {
        $csvPath = storage_path('app/localization/UIStrings_Dynamic.csv');

        if (!file_exists($csvPath)) {
            return response()->json([
                'error' => 'Localization file not found',
                'message' => 'CSV localization file not found'
            ], 404);
        }

        return response()->download($csvPath, 'UIStrings_Dynamic.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
