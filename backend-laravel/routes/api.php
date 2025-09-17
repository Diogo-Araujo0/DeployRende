<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LocalizationController;



Route::prefix('v1')->middleware('fixed.bearer.token')->group(function () {
    Route::apiResource('professions', App\Http\Controllers\Api\V1\ProfessionController::class);

    Route::get('training-types/by-profession', [App\Http\Controllers\Api\V1\TrainingTypeController::class, 'byProfession']);

    Route::apiResource('training-types', App\Http\Controllers\Api\V1\TrainingTypeController::class);
    Route::get('case-types/by-training-type', [App\Http\Controllers\Api\V1\CaseTypeController::class, 'byTrainingType']);

    Route::get('specialties/by-case-type', [App\Http\Controllers\Api\V1\SpecialtyController::class, 'byCaseType']);
    Route::apiResource('case-types', App\Http\Controllers\Api\V1\CaseTypeController::class);
    
    Route::apiResource('specialties', App\Http\Controllers\Api\V1\SpecialtyController::class);
    Route::apiResource('exam-sets', App\Http\Controllers\Api\V1\ExamSetController::class);

    // Clinical Scenes
    Route::get('clinical-scenes', [App\Http\Controllers\Api\V1\ClinicalSceneController::class, 'index']);

    Route::get('cases/by-specialty', [App\Http\Controllers\Api\V1\CaseModelController::class, 'bySpecialty']);
    Route::apiResource('cases', App\Http\Controllers\Api\V1\CaseModelController::class);
    
    Route::apiResource('evaluation-criteria', App\Http\Controllers\Api\V1\EvaluationCriterionController::class);

    Route::get('localization/static', [LocalizationController::class, 'downloadStaticCsv']);
    Route::get('localization/dynamic', [LocalizationController::class, 'downloadDynamicCsv']);
}); 