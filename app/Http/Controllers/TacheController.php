<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    public function index(Request $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return response()->json('Projet introuvable', 404);
        }
        $taches = $projet->taches;
        return response()->json([
            'tache' => $taches
        ]);
    }

    public function store(Request $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return response()->json('Projet introuvable', 404);
        }
        $validated = $request->validate([
            'titre' => 'required|string',
            'description' => 'nullable|string',
            'statut' => 'required|in:en_attente,en_cours,termine',
            'priorite' => 'required|in:basse,normale,haute',
            'date_echeance' => 'nullable|date'
        ]);
        $nouvelleTache = $projet->taches()->create($validated);
        return response()->json($nouvelleTache, 201);
    }

    public function show(Request $request, int $id, int $tacheId)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return response()->json('Projet introuvable', 404);
        }
        $tache = $projet->taches()->find($tacheId);
        if (!$tache) {
            return response()->json('Tâche introuvable', 404);
        }
        return response()->json($tache, 200);
    }

    public function update(Request $request, int $id, int $tacheId)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return response()->json('Projet introuvable', 404);
        }
        $tache = $projet->taches()->find($tacheId);
        if (!$tache) {
            return response()->json('Tache introuvable', 404);
        }
        $validated = $request->validate([
            'titre' => 'required|string',
            'description' => 'string|nullable',
            'statut' => 'required|in:en_attente,en_cours,termine',
            'priorite' => 'required|in:basse,normale,haute',
            'date_echeance' => 'nullable|date'
        ]);
        $tache->update($validated);
        $tache->refresh();
        return response()->json([
            'message' => 'Tâche modifiée avec succés',
            'tache' => $tache,
        ], 200);
    }

    public function destroy(Request $request, int $id, int $tacheId)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return response()->json('Projet introuvable', 404);
        }
        $tache = $projet->taches()->find($tacheId);
        if (!$tache) {
            return response()->json('Tâche introuvable', 404);
        }
        $tache->delete();
        return response()->json('Tâche supprimée avec succés', 200);
    }
}
