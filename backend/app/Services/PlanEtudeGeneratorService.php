<?php
namespace App\Services;

use App\Models\Filiere;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PlanEtudeGeneratorService
{
    /**
     * Générer un PDF du plan d'étude
     */
    public function generatePDF(Filiere $filiere, string $type, array $options): string
    {
        $data = $this->prepareData($filiere, $type, $options);

        $view = $type === 'detaille' ? 'pdf.plan-detaille' : 'pdf.plan-resume';

        $pdf = Pdf::loadView($view, $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true
            ]);

        $filename = sprintf(
            'plan_%s_%s_%s.pdf',
            $type,
            $filiere->code,
            now()->format('Y-m-d_H-i-s')
        );

        $path = 'plans/' . $filename;
        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    /**
     * Générer un aperçu du plan d'étude
     */
    public function generatePreview(Filiere $filiere, string $type, array $options): array
    {
        return $this->prepareData($filiere, $type, $options);
    }

    /**
     * Préparer les données pour la génération
     */
    private function prepareData(Filiere $filiere, string $type, array $options): array
    {
        // Vérifier si la filière a un plan d'étude
        if (!$filiere->planEtude) {
            return [
                'filiere' => $filiere,
                'semestres' => [],
                'total_credits' => 0,
                'total_heures' => 0,
                'options' => $options,
                'type' => $type,
                'generated_at' => now()
            ];
        }

        $uesGrouped = $filiere->planEtude->ues->groupBy('semestre.nom');

        $totalCredits = 0;
        $totalHeures = 0;

        $semestres = [];

        foreach ($uesGrouped as $semestreNom => $ues) {
            $semestreData = [
                'nom' => $semestreNom,
                'ues' => [],
                'total_credits_semestre' => 0,
                'total_heures_semestre' => 0
            ];

            foreach ($ues as $ue) {
                $ueData = [
                    'id' => $ue->id,
                    'titre' => $ue->titre,
                    'type' => $ue->type,
                    'ecues' => [],
                    'total_credits_ue' => 0,
                    'total_heures_ue' => 0
                ];

                foreach ($ue->ecues as $ecue) {
                    $ecueData = [
                        'id' => $ecue->id,
                        'code' => $ecue->code,
                        'titre' => $ecue->titre,
                        'hc' => $ecue->hc,
                        'htd' => $ecue->htd,
                        'htp' => $ecue->htp,
                        'total_heures' => $ecue->hc + $ecue->htd + $ecue->htp,
                        'credit_ecu' => $ecue->credit_ecu,
                        'coef_ecu' => $ecue->coef_ecu,
                        'regime' => $ecue->regime,
                        'methode_eval' => $ecue->methode_eval,
                        'statut' => $this->determineStatut($ecue)
                    ];

                    if ($type === 'detaille') {
                        if ($options['includeObjectifs'] ?? false) {
                            $ecueData['objectifs'] = $ecue->objectifs->pluck('contenu')->toArray();
                        }
                        if ($options['includePrerequis'] ?? false) {
                            $ecueData['prerequis'] = $ecue->prerequis->pluck('contenu')->toArray();
                        }
                        if ($options['includeDescriptifs'] ?? false) {
                            $ecueData['descriptifs'] = $ecue->descriptifs->pluck('contenu')->toArray();
                        }
                    }

                    $ueData['ecues'][] = $ecueData;
                    $ueData['total_credits_ue'] += $ecue->credit_ecu;
                    $ueData['total_heures_ue'] += $ecueData['total_heures'];
                }

                $semestreData['ues'][] = $ueData;
                $semestreData['total_credits_semestre'] += $ueData['total_credits_ue'];
                $semestreData['total_heures_semestre'] += $ueData['total_heures_ue'];
            }

            $semestres[] = $semestreData;
            $totalCredits += $semestreData['total_credits_semestre'];
            $totalHeures += $semestreData['total_heures_semestre'];
        }

        return [
            'filiere' => $filiere,
            'semestres' => $semestres,
            'total_credits' => $totalCredits,
            'total_heures' => $totalHeures,
            'options' => $options,
            'type' => $type,
            'generated_at' => now()
        ];
    }

    /**
     * Déterminer le statut d'une ECUE
     */
    private function determineStatut($ecue): string
    {
        if ($ecue->valide_par) {
            return 'validé';
        }
        if ($ecue->gere_par) {
            return 'en_cours';
        }
        return 'brouillon';
    }
}
