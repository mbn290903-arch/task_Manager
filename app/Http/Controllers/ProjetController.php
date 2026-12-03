<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\App\Models\Projet;


class ProjetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $projets = $user->projets;
        return response()->json($projets);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            "nom" => "string|required",
            "description" => "string|nullable",
            "statut" => "required|in:en_attente,en_cours,termine",
            "date_debut" => "required|date",
            "date_fin" => "nullable|date",
        ]);
        $projet = $user->projets()->create($validated);
        return response()->json($projet, 201);
    }

    public function show(Request $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return response()->json('Projet introuvable', 404);
        }
        return response()->json($projet, 200);
    }

    public function update(Request $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return response()->json('Projet inexistant', 404);
        }
        $validated = $request->validate([
            "nom" => "string|required",
            "description" => "string|nullable",
            "statut" => "required|in:en_attente,en_cours,termine",
            "date_debut" => "required|date",
            "date_fin" => "nullable|date",
        ]);
        $projet->update($validated);
        $projet->refresh();
        return response()->json([
            'message' => 'Projet modifié avec succés',
            'projet' => $projet,
            ], 200);
    }

    public function destroy(Request $request, int $id){
        $user = $request->user();
        $projet= $user->projets()->find($id);
        if(!$projet){
            return response()->json('Aucun projet trouvé',404);
        }
        $projet->delete();
        return response()->json('Projet supprimé avec succés', 200);
    }
}
