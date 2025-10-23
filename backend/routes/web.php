<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::prefix('plan-etude')->group(function () {
    Route::get('filieres', [PlanEtudeController::class, 'getFilieres']);
    Route::get('semestres', [PlanEtudeController::class, 'getSemestres']);
    Route::get('filiere/{filiereId}', [PlanEtudeController::class, 'getPlanByFiliere']);
    Route::get('filiere/{filiereId}/ues', [PlanEtudeController::class, 'getUesByFiliere']);
    Route::get('ue/{ueId}/ecues', [PlanEtudeController::class, 'getEcuesByUe']);
    Route::post('generate', [PlanEtudeController::class, 'generatePlan']);
    Route::post('preview', [PlanEtudeController::class, 'previewPlan']);
    Route::get('download/{filename}', [PlanEtudeController::class, 'downloadPlan'])
         ->name('plan.download');
});


require __DIR__.'/auth.php';
