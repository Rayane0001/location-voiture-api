<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agence;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

class AgenceController extends Controller
{

    /**
     * Retrieve a list of agencies with optional filtering and sorting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Agence::query();

            if ($request->has('ville')) {
                $query->where('ville', 'LIKE', '%' . $request->ville . '%');
            }

            if ($request->has('code_postal')) {
                $query->where('code_postal', 'LIKE', '%' . $request->code_postal . '%');
            }

            $allowedSortColumns = ['nom', 'ville', 'code_postal'];

            $sortBy = $request->get('sort_by', 'nom');
            $sortOrder = $request->get('sort_order', 'asc');

            if (!in_array($sortBy, $allowedSortColumns)) {
                $sortBy = 'nom';
            }

            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortOrder = 'asc';
            }

            $query->orderBy($sortBy, $sortOrder);


            $agences = $query->get();

            return response()->json([
                'message' => 'Liste des agences récupérée avec succès.',
                'agences' => $agences,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des agences.',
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
