<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\Api\PlanEtudeController; // Ajoutez cette ligne en haut
use App\Http\Controllers\FiliereController; // Ajoutez cette ligne en haut
use App\Http\Controllers\HuggingFaceChatController;
use App\Http\Controllers\ChatController;

Route::post('/chat', [ChatController::class, 'chat']);


Route::apiResource('filieres', FiliereController::class);
Route::post('register', [AuthController::class , 'register']);
Route::post('login', [AuthController::class , 'login']);
Route::middleware('auth:api')->group(function () {
       Route::get('get-user', [AuthController::class, 'userInfo']); 
  
    });
Route::prefix('plan-etude')->group(function () {
    Route::get('/filieres', [PlanEtudeController::class, 'getFilieres']);
    Route::get('/semestres', [PlanEtudeController::class, 'getSemestres']);
    Route::get('/filiere/{filiereId}', [PlanEtudeController::class, 'getPlanByFiliere']);
    Route::get('/filiere/{filiereId}/ues', [PlanEtudeController::class, 'getUesByFiliere']);
    Route::get('/ue/{ueId}/ecues', [PlanEtudeController::class, 'getEcuesByUe']);
    Route::post('/generate', [PlanEtudeController::class, 'generatePlan']);
    Route::post('/preview', [PlanEtudeController::class, 'previewPlan']);
    Route::get('/download/{filename}', [PlanEtudeController::class, 'downloadPlan'])->name('plan.download');
});