<?php

namespace App\Http\Requests;


// app/Http/Requests/GeneratePlanRequest.php

use Illuminate\Foundation\Http\FormRequest;

class GeneratePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'filiere_id' => 'required|exists:filieres,id',
            'type_generation' => 'required|in:resume,detaille',
            'options' => 'required|array',
            'options.includeObjectifs' => 'boolean',
            'options.includePrereqius' => 'boolean',
            'options.includeDescriptifs' => 'boolean',
            'options.includeHeuresDetails' => 'boolean',
            'options.includeCredits' => 'boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'filiere_id.required' => 'La filière est obligatoire',
            'filiere_id.exists' => 'Cette filière n\'existe pas',
            'type_generation.required' => 'Le type de génération est obligatoire',
            'type_generation.in' => 'Le type de génération doit être "resume" ou "detaille"',
            'options.required' => 'Les options de génération sont obligatoires',
        ];
    }
}
