<?php

// app/Http/Resources/EcueResource.php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EcueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'titre' => $this->titre,
            'semestre_id' => $this->semestre_id,
            'ue_id' => $this->ue_id,
            'valide_par' => $this->valide_par,
            'gere_par' => $this->gere_par,
            'hc' => $this->hc,
            'htd' => $this->htd,
            'htp' => $this->htp,
            'credit_ecu' => $this->credit_ecu,
            'coef_ecu' => $this->coef_ecu,
            'credit_ue' => $this->credit_ue,
            'coef_ue' => $this->coef_ue,
            'regime' => $this->regime,
            'moyenne_formula' => $this->moyenne_formula,
            'methode_eval' => $this->methode_eval,
            'statut' => $this->getStatut(), // Méthode à ajouter dans le modèle
            'validateur' => $this->whenLoaded('validateur', function () {
                return [
                    'id' => $this->validateur->id,
                    'name' => $this->validateur->name,
                    'email' => $this->validateur->email
                ];
            }),
            'gestionnaire' => $this->whenLoaded('gestionnaire', function () {
                return [
                    'id' => $this->gestionnaire->id,
                    'name' => $this->gestionnaire->name,
                    'email' => $this->gestionnaire->email
                ];
            }),
            'objectifs' => ObjectifResource::collection($this->whenLoaded('objectifs')),
           'prerequis' => PrerequisResource::collection($this->whenLoaded('prerequis')),
            'descriptifs' => DescriptifResource::collection($this->whenLoaded('descriptifs')),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString()
        ];
    }
}