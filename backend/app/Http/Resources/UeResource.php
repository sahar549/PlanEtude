<?php

// app/Http/Resources/UeResource.php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'type' => $this->type,
            'semestre_id' => $this->semestre_id,
            'plan_etude_id' => $this->plan_etude_id,
            'semestre' => $this->whenLoaded('semestre', function () {
                return [
                    'id' => $this->semestre->id,
                    'nom' => $this->semestre->nom
                ];
            }),
            'ecues' => EcueResource::collection($this->whenLoaded('ecues')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString()
        ];
    }
}
