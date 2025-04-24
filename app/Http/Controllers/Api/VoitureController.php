<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voiture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoitureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $voitures = Voiture::all();
            return response()->json([
                'message' => 'Liste des voitures récupérée avec succès.',
                'voitures' => $voitures,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des voitures.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retrieve a list of cars for a specific agency with optional sorting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the agency.
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexByAgence(Request $request, int $id): JsonResponse
    {
        try {
            $query = Voiture::where('id_agence', $id)->with('categorie');;

            $allowedSortColumns = ['etat', 'categorie'];

            $sortBy = $request->get('sort_by', 'etat');
            $sortOrder = $request->get('sort_order', 'asc');

            if (!in_array($sortBy, $allowedSortColumns)) {
                $sortBy = 'etat';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'asc';
            }

            if ($sortBy === 'categorie') {
                $query->join('categories', 'voitures.id_categorie', '=', 'categories.id_categorie')
                    ->orderBy('categories.nom', $sortOrder);
            } else {
                $query->orderBy('etat', $sortOrder);
            }

            $voitures = $query->get();

            return response()->json([
                'message' => 'Liste des voitures pour l\'agence ' . $id . ' récupérée avec succès.',
                'voitures' => $voitures,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des voitures pour l\'agence.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
