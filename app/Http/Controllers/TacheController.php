<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTacheRequest;
use App\Http\Requests\UpdateTacheRequest;
use App\Http\Resources\TacheResource;

class TacheController extends Controller
{
    public function index(Request $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error('Projet introuvable', 404);
        }
        $taches = $projet->taches;
        $taches = TacheResource::collection($taches);
        return ApiResponse::success(
            'Liste des tâches récupérée avec succès',
            $taches
        );
    }

    public function store(StoreTacheRequest $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error('Projet introuvable', 404);
        }
        $validated = $request->validated();
        $nouvelleTache = $projet->taches()->create($validated);
        return ApiResponse::success(
            'Tâche créée avec succès',
            new TacheResource($nouvelleTache),
            201
        );
    }

    public function show(Request $request, int $id, int $tacheId)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error('Projet introuvable', 404);
        }
        $tache = $projet->taches()->find($tacheId);
        if (!$tache) {
            return ApiResponse::error('Tâche introuvable', 404);
        }
        return ApiResponse::success(
            'Tâche récupérée avec succès',
            new TacheResource($tache),
        );
    }

    public function update(UpdateTacheRequest $request, int $id, int $tacheId)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error('Projet introuvable', 404);
        }
        $tache = $projet->taches()->find($tacheId);
        if (!$tache) {
            return ApiResponse::error('Tache introuvable', 404);
        }
        $validated = $request->validated();
        $tache->update($validated);
        $tache->refresh();
        return ApiResponse::success(
            'Tâche modifiée avec succès',
            new TacheResource($tache),
        );
    }

    public function destroy(Request $request, int $id, int $tacheId)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error('Projet introuvable', 404);
        }
        $tache = $projet->taches()->find($tacheId);
        if (!$tache) {
            return ApiResponse::error('Tâche introuvable', 404);
        }
        $tache->delete();
        return ApiResponse::success('Tâche supprimée avec succès');
    }
}
