<?php

namespace App\Http\Controllers\Api;

use App\Enums\EtatVoiture;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Garantie;
use App\Models\Location;
use App\Models\Option;
use App\Models\Voiture;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created reservation in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'id_client' => 'required|exists:clients,id_client',
                'id_voiture_reservee' => 'required|exists:voitures,id_voiture',
                'id_garantie' => 'required|exists:garanties,id_garantie',
                'options_ids' => 'nullable|array',
                'options_ids.*' => 'exists:options,id_option',
                'date_debut' => 'required|date|after_or_equal:today',
                'date_fin' => 'required|date|after:date_debut',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $e->errors(),
            ], 422);
        }

        try {
            $client = Client::find($request->id_client);
            $voiture = Voiture::with('categorie')->find($request->id_voiture_reservee);
            $garantie = Garantie::find($request->id_garantie);
            $options = Option::whereIn('id_option', $request->options_ids ?? [])->get();


            if ($voiture->etat !== EtatVoiture::DISPONIBLE) {
                return response()->json([
                    'message' => 'La voiture sélectionnée n\'est pas disponible.',
                ], 409);
            }


            $idAgenceDepart = $voiture->id_agence;
            $idAgenceRetour = $idAgenceDepart;

            $dateDebut = new \DateTime($request->date_debut);
            $dateFin = new \DateTime($request->date_fin);
            $duree = $dateDebut->diff($dateFin)->days;

            $tarifJournalierBaseVoiture = $voiture->categorie->tarif_journalier_base ?? 0;
            $tarifJournalierGarantie = $garantie->tarif_journalier ?? 0;

            $coutOptions = $options->sum(function ($option) use ($duree) {
                return ($option->tarif_journalier ?? 0) * $duree;
            }) ?? 0;

            $montantTotalEstime = (($tarifJournalierBaseVoiture + $tarifJournalierGarantie) * $duree) + $coutOptions;


            $location = new Location();
            $location->date_debut = $request->date_debut;
            $location->date_fin = $request->date_fin;
            $location->date_reservation = now();
            $location->montant_total_estime = $montantTotalEstime;
            $location->statut = 'EN_COURS';
            $location->id_client = $request->id_client;
            $location->id_voiture_reservee = $request->id_voiture_reservee;
            $location->id_agence_depart = $idAgenceDepart;
            $location->id_agence_retour = $idAgenceRetour;
            $location->id_garantie = $request->id_garantie;

            $location->save();

            if ($request->has('options_ids') && !empty($request->options_ids)) {
                $location->options()->attach($request->options_ids);
            }

            $voiture->etat = 'RESERVEE';
            $voiture->save();


            return response()->json([
                'message' => 'Réservation créée avec succès.',
                'reservation' => $location->load(['client', 'voiture.categorie', 'garantie', 'options']), // Adapter le chargement des relations
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la création de la réservation.',
                'error' => $e->getMessage(),
            ], 500);
        }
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
