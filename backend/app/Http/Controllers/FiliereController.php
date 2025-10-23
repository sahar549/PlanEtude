<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FiliereController extends Controller
{
    /**
     * Afficher la liste des filières
     */
    public function index()
    {
        $filieres = Filiere::with('createur')->latest()->get();
        return response()->json($filieres);
    }

    /**
     * Créer une nouvelle filière
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:filieres,code',
            'niveau' => 'required|string|max:100',
        ]);

        $filiere = Filiere::create([
            'nom' => $request->nom,
            'code' => $request->code,
            'niveau' => $request->niveau,
            'created_by' => 1 ,
        ]);

        $filiere->load('createur');

        return response()->json([
            'message' => 'Filière créée avec succès',
            'filiere' => $filiere
        ], 201);
    }

    /**
     * Afficher une filière spécifique
     */
    public function show(Filiere $filiere)
    {
        $filiere->load('createur', 'planEtude');
        return response()->json($filiere);
    }

    /**
     * Mettre à jour une filière
     */
    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:50', Rule::unique('filieres', 'code')->ignore($filiere->id)],
            'niveau' => 'required|string|max:100',
        ]);

        $filiere->update([
            'nom' => $request->nom,
            'code' => $request->code,
            'niveau' => $request->niveau,
        ]);

        $filiere->load('createur');

        return response()->json([
            'message' => 'Filière mise à jour avec succès',
            'filiere' => $filiere
        ]);
    }

    /**
     * Supprimer une filière
     */
    public function destroy(Filiere $filiere)
    {
        // Vérifier s'il y a des plans d'étude associés
       if ($filiere->planEtude) {
    return response()->json([
        'message' => 'Impossible de supprimer cette filière car elle contient un plan d\'étude'
    ], 400);
}

        $filiere->delete();

        return response()->json([
            'message' => 'Filière supprimée avec succès'
        ]);
    }
}