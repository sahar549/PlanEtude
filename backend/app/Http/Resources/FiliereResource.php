<?php

//app/Http/Resources/FiliereResource.php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FiliereResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'nom' => $this->nom,
            'niveau' => $this->niveau,
            'created_by' => $this->created_by,
            'chef_departement_id' => $this->admin_id,
            'administrateur' => $this->whenLoaded('administrateur', function () {
                return [
                    'id' => $this->administrateur->id,
                    'name' => $this->administrateur->name,
                    'email' => $this->administrateur->email
                ];
            }),
            'createur' => $this->whenLoaded('createur', function () {
                return [
                    'id' => $this->createur->id,
                    'name' => $this->createur->name,
                    'email' => $this->createur->email
                ];
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString()
        ];
    }
}