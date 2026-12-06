<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjetResource;
use App\Http\Requests\StoreProjetRequest;
use App\Http\Requests\UpdateProjetRequest;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;

class ProjetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $projets = $user->projets;
        $projets = ProjetResource::collection($projets);
        return ApiResponse::success(
            'Liste des projets récupérée avec succès',
            $projets
        );
    }

    public function store(StoreProjetRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();
        $projet = $user->projets()->create($validated);
        return ApiResponse::success(
            'Projet créé avec succès',
            new ProjetResource($projet),
            201
        );
    }

    public function show(Request $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error(
                'Projet introuvable',
                404
            );
        }
        $projet = new ProjetResource($projet);
        return ApiResponse::success(
            'Projet récupéré avec succès',
            $projet,
        );
    }

    public function update(UpdateProjetRequest $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error(
                'Projet introuvable',
                404
            );
        }
        $validated = $request->validated();
        $projet->update($validated);
        $projet->refresh();
        return ApiResponse::success(
            'Projet modifié avec succès',
            new ProjetResource($projet),
        );
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        $projet = $user->projets()->find($id);
        if (!$projet) {
            return ApiResponse::error(
                'Aucun projet trouvé',
                404
            );
        }
        $projet->delete();
        return ApiResponse::success(
            'Projet supprimé avec succès',
        );
    }
}
