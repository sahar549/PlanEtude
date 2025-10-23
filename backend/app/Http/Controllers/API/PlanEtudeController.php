<?php

// app/Http/Controllers/Api/PlanEtudeController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlanEtudeResource;
use App\Http\Resources\FiliereResource;
use App\Http\Resources\UeResource;
use App\Http\Resources\EcueResource;
use App\Models\Filiere;
use App\Models\PlanEtude;
use App\Models\Ue;
use App\Models\Ecue;
use App\Models\Semestre;
use App\Services\PlanEtudeGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PlanEtudeController extends Controller
{
    protected $planGenerator;

    public function __construct(PlanEtudeGeneratorService $planGenerator)
    {
        $this->planGenerator = $planGenerator;
    }

    /**
     * Récupérer toutes les filières
     */
    public function getFilieres(): JsonResponse
    {
        $filieres = Filiere::all();
        return response()->json([
            'data' => FiliereResource::collection($filieres)
        ]);
    }

    /**
     * Récupérer tous les semestres
     */
    public function getSemestres(): JsonResponse
    {
        $semestres = Semestre::all();
        return response()->json([
            'data' => $semestres
        ]);
    }

    /**
     * Récupérer le plan d'étude d'une filière
     */
    public function getPlanByFiliere($filiereId): JsonResponse
{
    $filiere = Filiere::with([
        'planEtude.ues.ecues.validateur',
        'planEtude.ues.ecues.gestionnaire',
        'planEtude.ues.semestre','planEtude.ues.ecues.objectifs',
    'planEtude.ues.ecues.prerequis',
    'planEtude.ues.ecues.descriptifs'
    ])->findOrFail($filiereId);

    $ues = optional($filiere->planEtude)->ues ?? collect();

    if ($ues->isEmpty()) {
        return response()->json([
            'message' => 'Aucun plan d\'étude trouvé pour cette filière'
        ], 404);
    }

    return response()->json([
        'data' => [
            'filiere' => new FiliereResource($filiere),
            'plan_etude' => new PlanEtudeResource($filiere->planEtude),
            'ues' => UeResource::collection($ues),
            'ecues' => EcueResource::collection($ues->flatMap->ecues)
        ]
    ]);
}

    /**
     * Récupérer les UEs d'une filière regroupées par semestre
     */
   public function getUesByFiliere($filiereId): JsonResponse
{
    $filiere = Filiere::with(['planEtude'])->findOrFail($filiereId);

    if (!$filiere->planEtude) {
        return response()->json([
            'message' => 'Aucun plan d\'étude trouvé pour cette filière'
        ], 404);
    }

    // Ici on filtre les UEs par plan_etude_id
    $ues = Ue::with(['semestre', 'ecues'])
        ->where('plan_etude_id', $filiere->planEtude->id)
        ->get()
        ->groupBy(fn ($ue) => $ue->semestre->nom);

    return response()->json([
        'data' => $ues->map(function ($ues, $semestre) {
            return [
                'semestre' => $semestre,
                'ues' => UeResource::collection($ues)
            ];
        })->values()
    ]);
}


    /**
     * Récupérer les ECUEs d'une UE
     */
    public function getEcuesByUe($ueId): JsonResponse
    {
        $ue = Ue::with(['ecues.validateur', 'ecues.gestionnaire', 'ecues.commentaires'])
            ->findOrFail($ueId);

        return response()->json([
            'data' => [
                'ue' => new UeResource($ue),
                'ecues' => EcueResource::collection($ue->ecues)
            ]
        ]);
    }

    /**
     * Générer un plan d'étude en PDF
     */
    public function generatePlan(Request $request): JsonResponse
{
    $request->validate([
        'filiere_id' => 'required|exists:filieres,id',
        'type_generation' => 'required|in:resume,detaille',
        'options' => 'required|array',
        'options.includeObjectifs' => 'boolean',
        'options.includePrerequis' => 'boolean',
        'options.includeDescriptifs' => 'boolean',
        'options.includeHeuresDetails' => 'boolean',
        'options.includeCredits' => 'boolean'
    ]);

    try {
        $filiere = Filiere::with([
            'planEtude.ues.ecues.validateur',
            'planEtude.ues.ecues.gestionnaire',
            'planEtude.ues.semestre','planEtude.ues.ecues.objectifs',
    'planEtude.ues.ecues.prerequis',
    'planEtude.ues.ecues.descriptifs'
        ])->findOrFail($request->filiere_id);

        // Vérifier que la filière a bien un plan d'étude
        if (!$filiere->planEtude) {
            return response()->json([
                'message' => 'Aucun plan d\'étude trouvé pour cette filière'
            ], 404);
        }

        $pdfPath = $this->planGenerator->generatePDF(
            $filiere,
            $request->type_generation,
            $request->options
        );

        return response()->json([
            'message' => 'Plan d\'étude généré avec succès',
            'pdf_url' => url('storage/' . $pdfPath),
            'download_url' => route('plan.download', ['filename' => basename($pdfPath)])
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Erreur lors de la génération du plan',
            'error' => $e->getMessage()
        ], 500);
    }
}


    /**
     * Télécharger un plan d'étude
     */
    public function downloadPlan($filename)
    {
        $path = storage_path('app/public/plans/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'Fichier non trouvé');
        }

        return response()->download($path);
    }

    /**
     * Prévisualiser un plan d'étude
     */
  public function previewPlan(Request $request): JsonResponse
{
    $request->validate([
        'filiere_id' => 'required|exists:filieres,id',
        'type_generation' => 'required|in:resume,detaille',
        'options' => 'required|array'
    ]);

    // Charger la filière avec son plan et ses UEs filtrées correctement
    $filiere = Filiere::with([
        'planEtude' => function ($query) {
            $query->with([
                'ues' => function ($q) {
                    $q->with([
                        'semestre',
                        'ecues.validateur',
                        'ecues.gestionnaire',
                        'ecues.objectifs',
                        'ecues.prerequis',
                        'ecues.descriptifs'
                    ]);
                }
            ]);
        }
    ])->findOrFail($request->filiere_id);

    // Vérifier qu’il existe bien un plan
    if (!$filiere->planEtude) {
        return response()->json([
            'message' => 'Aucun plan d\'étude trouvé pour cette filière'
        ], 404);
    }

    $preview = $this->planGenerator->generatePreview(
        $filiere,
        $request->type_generation,
        $request->options
    );

    return response()->json([
        'data' => $preview
    ]);
}

}