<?php

namespace App\Http\Controllers\Api;

use App\Enums\EtatVoiture;
use App\Enums\RoleUser;
use App\Enums\TypeDocument;
use App\Enums\StatutLocation;
use App\Http\Controllers\Controller;
use App\Jobs\GenerateReturnPdf;
use App\Models\Agence;
use App\Models\Client;
use App\Models\Document;
use App\Models\Garantie;
use App\Models\Location;
use App\Models\Option;
use App\Models\Retour;
use App\Models\Retrait;
use App\Models\Voiture;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\ValidationException;
use App\Jobs\GenerateWithdrawalPdf;
use App\Jobs\SendWithdrawalDocumentEmail;
use App\Jobs\SendReturnDocumentEmail;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user()->load('roles');
            $query = Location::query();

            $userRole = $user->role->value;

            if ($userRole === "ADMIN") {
            } elseif ($userRole === "AGENT") {
                $agentAgenceId = $user->agent->id_agence ?? null;
                if ($agentAgenceId) {
                    $query->where(function(Builder $q) use ($agentAgenceId) {
                        $q->where('id_agence_depart', $agentAgenceId)
                            ->orWhere('id_agence_retour', $agentAgenceId);
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }

            } elseif ($userRole === "CLIENT") {
                $clientId = $user->client->id_client ?? null;
                if ($clientId) {
                    $query->where('id_client', $clientId);
                } else {
                    $query->whereRaw('1 = 0');
                }

            } else {
                return response()->json([
                    'message' => 'Accès non autorisé.',
                ], 403);
            }

            if ($request->has('client_id')) {
                $query->where('id_client', $request->client_id);
            }

            if ($request->has('agence_id')) {
                $query->where('id_agence_depart', $request->agence_id);
            }

            if ($request->has('date_debut')) {
                $query->whereDate('date_debut', '>=', $request->date_debut);
            }

            if ($request->has('date_fin')) {
                $query->whereDate('date_fin', '<=', $request->date_fin);
            }

            $query->with(['client', 'voiture.categorie', 'agenceDepart', 'agenceRetour', 'garantie', 'options', 'retrait', 'retour']);


            $reservations = $query->get();


            return response()->json([
                'message' => 'Liste des réservations récupérée avec succès.',
                'reservations' => $reservations,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des réservations.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retrieve a list of reservations for a specific car.
     * Accessible by roles with appropriate permissions (e.g., Agent, Admin).
     *
     * @param  int  $id  The ID of the car.
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexByVoiture(int $id): JsonResponse
    {
        try {
            $voiture = Voiture::find($id);
            if (!$voiture) {
                return response()->json([
                    'message' => 'Voiture non trouvée.',
                ], 404);
            }


            $reservations = Location::where('id_voiture_reservee', $id)
            ->with(['client', 'voiture.categorie', 'agenceDepart', 'agenceRetour', 'garantie', 'options'])
            ->get();

            return response()->json([
                'message' => 'Liste des réservations pour la voiture ' . $id . ' récupérée avec succès.',
                'voiture' => $voiture,
                'reservations' => $reservations,
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Voiture ou réservation non trouvée.',
            ], 404);
        }
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des réservations de la voiture.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    /**
     * Retrieve a list of reservations for a specific agency.
     * Access can be controlled based on user roles within the method itself.
     *
     * @param  int  $id  The ID of the agency.
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexByAgence(int $id): JsonResponse
    {
        try {
            $agence = Agence::find($id);
            if (!$agence) {
                return response()->json([
                    'message' => 'Agence non trouvée.',
                ], 404);
            }


            $reservations = Location::where(function($query) use ($id) {
                $query->where('id_agence_depart', $id)
                    ->orWhere('id_agence_retour', $id);
            })
                ->with(['client', 'voiture.categorie', 'agenceDepart', 'agenceRetour', 'garantie', 'options'])
                ->get();



            return response()->json([
                'message' => 'Liste des réservations pour l\'agence ' . $id . ' récupérée avec succès.',
                'agence' => $agence,
                'reservations' => $reservations,
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Agence ou réservation non trouvée.',
            ], 404);
        }
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des réservations de l\'agence.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retrieve a list of reservations for a specific client.
     * Accessible by roles with appropriate permissions (e.g., Agent, Admin).
     *
     * @param  int  $id  The ID of the client.
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexByClient(int $id): JsonResponse
    {
        try {
            $client = Client::find($id);
            if (!$client) {
                return response()->json([
                    'message' => 'Client non trouvé.',
                ], 404);
            }


            $reservations = Location::where('id_client', $id)
                ->with(['client', 'voiture.categorie', 'agenceDepart', 'agenceRetour', 'garantie', 'options'])
                ->get();

            return response()->json([
                'message' => 'Liste des réservations pour le client ' . $id . ' récupérée avec succès.',
                'client' => $client,
                'reservations' => $reservations,
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Client ou réservation non trouvé.',
            ], 404);
        }
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des réservations du client.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created reservation in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // 1) Validation
        try {
            $request->validate([
                'id_client'             => 'required|exists:clients,id_client',
                'id_voiture_reservee'   => 'required|exists:voitures,id_voiture',
                'id_garantie'           => 'required|exists:garanties,id_garantie',
                'options_ids'           => 'nullable|array',
                'options_ids.*'         => 'exists:options,id_option',
                'date_debut'            => 'required|date|after_or_equal:today',
                'date_fin'              => 'required|date|after:date_debut',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors'  => $e->errors(),
            ], 422);
        }

        try {
            // 2) Chargements et calculs
            $client   = Client::findOrFail($request->id_client);
            $voiture  = Voiture::with('categorie')->findOrFail($request->id_voiture_reservee);
            $garantie = Garantie::findOrFail($request->id_garantie);
            $options  = Option::whereIn('id_option', $request->options_ids ?? [])->get();

            if ($voiture->etat !== EtatVoiture::DISPONIBLE) {
                return response()->json([
                    'message' => 'La voiture sélectionnée n\'est pas disponible.',
                ], 409);
            }

            $idAgenceDepart = $voiture->id_agence;
            $idAgenceRetour = $idAgenceDepart;

            $dateDebut = Carbon::parse($request->date_debut);
            $dateFin   = Carbon::parse($request->date_fin);
            $duree     = $dateDebut->diffInDays($dateFin);

            $tarifBase   = $voiture->categorie->tarif_journalier_base ?? 0;
            $tarifGar    = $garantie->tarif_journalier       ?? 0;
            $coutOptions = $options->sum(fn($opt) => ($opt->tarif_journalier ?? 0) * $duree);

            $montantTotal = ($tarifBase + $tarifGar) * $duree + $coutOptions;

            // 3) Création de la réservation
            $location = new Location();
            $location->date_debut           = $request->date_debut;
            $location->date_fin             = $request->date_fin;
            $location->date_reservation     = now();
            $location->montant_total_estime = $montantTotal;
            $location->id_client            = $request->id_client;
            $location->id_voiture_reservee  = $request->id_voiture_reservee;
            $location->id_agence_depart     = $idAgenceDepart;
            $location->id_agence_retour     = $idAgenceRetour;
            $location->id_garantie          = $request->id_garantie;

            // 4) Choix du statut selon la date_debut
            $aujourdhui = Carbon::today();
            if ($dateDebut->gt($aujourdhui)) {
                $location->statut = StatutLocation::CONFIRMEE;
            } else {
                $location->statut = StatutLocation::EN_COURS;
            }

            $location->save();

            // 5) Liaison des options
            if (!empty($request->options_ids)) {
                $location->options()->attach($request->options_ids);
            }

            // 6) Passage de la voiture en état réservée
            $voiture->etat = EtatVoiture::RESERVEE;
            $voiture->save();

            // 7) Réponse
            return response()->json([
                'message'     => 'Réservation créée avec succès.',
                'reservation' => $location->load([
                    'client',
                    'voiture.categorie',
                    'garantie',
                    'options'
                ]),
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la création de la réservation.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $reservation = Location::with([
                'client',
                'voiture.categorie',
                'agenceDepart',
                'agenceRetour',
                'garantie',
                'options'
            ])->findOrFail($id);


            return response()->json([
                'message' => 'Détails de la réservation ' . $id . ' récupérés avec succès.',
                'reservation' => $reservation,
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Réservation non trouvée.',
            ], 404);
        }
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des détails de la réservation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Handle the withdrawal of a car for a specific reservation.
     * Creates a Retrait record, updates statuses, triggers PDF generation/email.
     * Accessible by Agent or Admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the reservation (location).
     * @return \Illuminate\Http\JsonResponse
     */
    public function withdraw(Request $request, int $id): JsonResponse
    {
        try {
            // Validation des données de la requête
            $request->validate([
                'date_retrait' => 'required|date',
                'id_voiture' => 'required|exists:voitures,id_voiture',
                'kilometrage' => 'required|numeric|min:0',
                'niveau_essence' => 'required|numeric|min:0|max:100',
                'etat_exterieur' => 'nullable|string',
                'etat_interieur' => 'nullable|string',
                'etat_general_depart' => ['required', new Enum(EtatVoiture::class)],
                'commentaire' => 'nullable|string',
            ]);

            // Trouver la réservation
            $reservation = Location::with(['voiture', 'retrait', 'client'])->findOrFail($id);

            // Vérification si le retrait existe déjà
            if ($reservation->retrait) {
                return response()->json(['message' => 'Une demande de retrait a déjà été enregistrée pour cette réservation.'], 409);
            }

            // Vérification de la correspondance de la voiture réservée
            if ($request->id_voiture !== $reservation->id_voiture_reservee) {
                return response()->json(['message' => 'L\'ID de la voiture fournie ne correspond pas à la voiture réservée pour cette location.'], 409);
            }

            // Calcul des dates
            $dateDebutPrevue = Carbon::parse($reservation->date_debut);
            $dateRetrait = Carbon::parse($request->date_retrait);

            // Vérification de la date de retrait
            if ($dateRetrait->toDateString() < $dateDebutPrevue->toDateString()) {
                return response()->json(['message' => 'La date de retrait ne peut pas être antérieure à la date de début prévue de la réservation.'], 409);
            }

            // Vérification de l'état de la réservation
            if ($reservation->statut !== StatutLocation::EN_COURS && $reservation->statut !== StatutLocation::CONFIRMEE) {
                return response()->json(['message' => 'La réservation n\'est pas dans un état permettant le retrait du véhicule.'], 409);
            }

            // Vérification de l'état de la voiture
            $voiture = $reservation->voiture;
            if ($voiture->etat !== EtatVoiture::RESERVEE) {
                return response()->json(['message' => 'La voiture réservée n\'est pas dans l\'état attendu pour le retrait.'], 409);
            }

            // Créer un enregistrement de retrait
            $retrait = new Retrait();
            $retrait->id_location = $reservation->id_location;
            $retrait->id_user = Auth::id();
            $retrait->date_heure_retrait = $request->date_retrait;
            $retrait->kilometrage_depart = $request->kilometrage;
            $retrait->niveau_carburant_depart = $request->niveau_essence;
            $retrait->etat_exterieur = $request->etat_exterieur;
            $retrait->etat_interieur = $request->etat_interieur;
            $retrait->etat_general_depart = $request->etat_general_depart;
            $retrait->observations_depart = $request->commentaire;
            $retrait->save();

            // Mettre à jour la réservation et la voiture
            $reservation->statut = StatutLocation::EN_COURS;
            $reservation->save();

            $voiture->etat = EtatVoiture::EN_LOCATION;
            $voiture->save();

            // Générer le PDF
            GenerateWithdrawalPdf::dispatch($retrait->id_retrait);

            // Vérification et envoi de l'email si le client a un email
            if ($retrait->location->client && $retrait->location->client->email) {
                $fileName = 'retrait_' . $retrait->id_retrait . '.pdf';
                $publicUrl = asset('storage/documents/retraits/' . $fileName);

                // Déclencher l'envoi du document PDF par email
                SendWithdrawalDocumentEmail::dispatch($retrait->location->client->email, $publicUrl);
            } else {
                Log::warning("GenerateWithdrawalPdf Job: Client or email not found for Retrait ID {$retrait->id_retrait}. Email not sent.");
            }

            // Retourner une réponse avec le lien vers le PDF
            return response()->json([
                'message' => 'Retrait de la voiture pour la réservation ' . $id . ' enregistré avec succès.',
                'retrait' => $retrait,
                'reservation_statut' => $reservation->statut->value,
                'voiture_etat' => $voiture->etat->value,
                'pdf_url' => isset($publicUrl) ? $publicUrl : null,  // Lien vers le PDF
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Réservation non trouvée.'], 404);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Erreur de validation.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Une erreur est survenue lors de l\'enregistrement du retrait du véhicule.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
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
                'statut' => 'sometimes|required|in:CONFIRMEE,EN_COURS,TERMINEE,ANNULEE',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $e->errors(),
            ], 422);
        }

        try {
            $reservation = Location::with(['voiture', 'options'])->findOrFail($id);


            $newVoitureId = $request->id_voiture_reservee;
            $oldVoitureId = $reservation->id_voiture_reservee;

            if ($newVoitureId !== $oldVoitureId) {
                $newVoiture = Voiture::find($newVoitureId);
                if (!$newVoiture || $newVoiture->etat !== 'DISPONIBLE') {
                    return response()->json([
                        'message' => 'La nouvelle voiture sélectionnée n\'est pas disponible.',
                    ], 409);
                }
            } else {
                $newVoiture = $reservation->voiture;
            }

            $newGarantie = Garantie::find($request->id_garantie);
            $newOptions = Option::whereIn('id_option', $request->options_ids ?? [])->get();


            $dateDebut = new \DateTime($request->date_debut);
            $dateFin = new \DateTime($request->date_fin);
            $duree = $dateDebut->diff($dateFin)->days;

            $tarifJournalierBaseVoiture = $newVoiture->categorie->tarif_journalier_base ?? 0;
            $tarifJournalierGarantie = $newGarantie->tarif_journalier ?? 0;
            $coutOptions = $newOptions->sum(function ($option) use ($duree) {
                return ($option->tarif_journalier ?? 0) * $duree;
            }) ?? 0;

            $montantTotalEstime = (($tarifJournalierBaseVoiture + $tarifJournalierGarantie) * $duree) + $coutOptions;


            $reservation->id_client = $request->id_client;
            $reservation->id_voiture_reservee = $request->id_voiture_reservee;
            $reservation->id_garantie = $request->id_garantie;
            $reservation->date_debut = $request->date_debut;
            $reservation->date_fin = $request->date_fin;
            $reservation->montant_total_estime = $montantTotalEstime;
            $reservation->statut = $request->statut ?? $reservation->statut;


            if ($request->has('options_ids')) {
                $reservation->options()->sync($request->options_ids);
            } else {
                if ($request->has('options_ids') && empty($request->options_ids)) {
                    $reservation->options()->sync([]);
                }
            }

            $reservation->save();

            if ($newVoitureId !== $oldVoitureId) {
                $oldVoiture = Voiture::find($oldVoitureId);
                if ($oldVoiture && $oldVoiture->etat === 'RESERVEE') {

                    $oldVoiture->etat = 'DISPONIBLE';
                    $oldVoiture->save();
                }
                $newVoiture->etat = 'RESERVEE';
                $newVoiture->save();
            }

            return response()->json([
                'message' => 'Réservation mise à jour avec succès.',
                'reservation' => $reservation->load(['client', 'voiture.categorie', 'agenceDepart', 'agenceRetour', 'garantie', 'options']),
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Réservation non trouvée.',
            ], 404);
        }
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la mise à jour de la réservation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel a specific reservation by changing its status to 'Annulée'.
     * Possible if the start date is not passed. Accessible by Client or Agent/Admin.
     *
     * @param  int  $id  The ID of the reservation (location).
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancel(int $id): JsonResponse
    {
        try {
            $reservation = Location::with(['voiture', 'documents'])->findOrFail($id);

            $user = Auth::user()->load('client', 'roles');
            $isAuthorized = false;
            if ($user->role->value === 'ADMIN' OR $user->role->value === 'AGENT') { $isAuthorized = true; }
            elseif ($user->role->value === 'CLIENT') {
                $clientId = $user->client->id_client ?? null;
                if ($clientId && $reservation->id_client === $clientId) { $isAuthorized = true; }
            }
            if (!$isAuthorized) {
                return response()->json([ 'message' => 'Accès non autorisé pour annuler cette réservation.', ], 403);
            }

            $dateDebut = Carbon::parse($reservation->date_debut);
            if ($dateDebut->isPast()) {
                return response()->json([ 'message' => 'Impossible d\'annuler une réservation dont la date de début est déjà passée.', ], 409);
            }

            if ($reservation->statut === StatutLocation::TERMINEE || $reservation->statut === StatutLocation::ANNULEE) {
                return response()->json([ 'message' => 'Cette réservation est déjà terminée ou annulée.', ], 409);
            }

            $reservation->statut = StatutLocation::ANNULEE;

            $reservation->documents()
                ->whereIn('type_document', [TypeDocument::FACTURE_PROVISOIRE, TypeDocument::FACTURE_FINALE])
                ->delete();

            $voiture = $reservation->voiture;
            if ($voiture && $voiture->etat === EtatVoiture::RESERVEE) {
                $autresReservationsActivesFutures = Location::where('id_voiture_reservee', $voiture->id_voiture)
                    ->where('id_location', '!=', $reservation->id_location)
                    ->whereIn('statut', [StatutLocation::EN_COURS, StatutLocation::CONFIRMEE])
                    ->where('date_fin', '>=', Carbon::today())
                    ->exists();

                if (!$autresReservationsActivesFutures) {
                    $voiture->etat = EtatVoiture::DISPONIBLE;
                    $voiture->save();
                }
            }

            $reservation->save();

            return response()->json([
                'message' => 'Réservation ' . $id . ' annulée avec succès.',
                'reservation' => $reservation->load(['voiture', 'documents']),
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Réservation non trouvée.',
            ], 404);
        }
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de l\'annulation de la réservation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Gestion du retour d’une voiture.
     */
    public function retourVoiture(Request $request, string $id): JsonResponse
    {
        // 1) Validation
        $data = $request->validate([
            'date_retour'      => 'required|date',
            'kilometrage'      => 'required|numeric',
            'niveau_essence'   => 'required|numeric|min:0|max:100',
            'etat_exterieur'   => 'required|string',
            'etat_interieur'   => 'required|string',
            'commentaire'      => 'nullable|string',
        ]);

        try {
            // 2) Charger la réservation avec client et voiture
            $loc = Location::with(['voiture', 'client'])->findOrFail($id);

            if ($loc->statut === StatutLocation::TERMINEE->value) {
                return response()->json(['message' => 'Cette réservation est déjà terminée.'], 400);
            }

            // 3) Mettre à jour l’état et kilométrage de la voiture
            $voiture = $loc->voiture;
            $voiture->kilometrage = $data['kilometrage'];
            $voiture->etat = EtatVoiture::DISPONIBLE->value;
            $voiture->save();

            // 4) Statut de la réservation
            $loc->statut = StatutLocation::TERMINEE->value;
            $loc->save();

            // 5) Créer ou mettre à jour la ligne dans retours
            $retour = Retour::firstOrNew(['id_location' => $loc->id_location]);
            $retour->date_heure_retour       = Carbon::parse($data['date_retour']);
            $retour->kilometrage_retour      = $data['kilometrage'];
            $retour->niveau_carburant_retour = $data['niveau_essence'];
            $retour->etat_exterieur          = $data['etat_exterieur']; // Utilisation de la colonne correcte
            $retour->etat_interieur          = $data['etat_interieur']; // Utilisation de la colonne correcte
            $retour->observations_retour     = $data['commentaire'];
            $retour->id_user                 = Auth::id();
            $retour->save();

            // 6) Génération asynchrone du PDF (vue Blade: resources/views/pdf/return.blade.php)
            GenerateReturnPdf::dispatch($retour->id_retour);

            // 7) Envoi du mail avec le PDF (job à créer ci-dessous)
            if ($loc->client && $loc->client->email_contact) {
                $fileName     = 'retour_' . $retour->id_retour . '_' . now()->format('Ymd_His') . '.pdf';
                $relativePath = 'documents/retours/' . $fileName;
                SendReturnDocumentEmail::dispatch(
                    $loc->client->email_contact,
                    $relativePath
                );
            } else {
                Log::warning("SendReturnDocumentEmail: email client manquant pour Retour ID {$retour->id_retour}");
            }

            // 8) URL publique du PDF
            $publicUrl = asset('storage/documents/retours/' . $fileName);

            return response()->json([
                'message' => 'Retour enregistré avec succès.',
                'retour'  => $retour,
                'pdf_url' => $publicUrl,
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Réservation introuvable.'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors du traitement du retour.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Gestion du retour d’une voiture.
     */
    public function retourVoiture(Request $request, string $id): JsonResponse
    {
        // 1. Validation des champs
        $data = $request->validate([
            'date_retour'      => 'required|date',
            'kilometrage'      => 'required|numeric',
            'niveau_essence'   => 'required|numeric|min:0|max:100',
            'etat_exterieur'   => 'required|string',
            'etat_interieur'   => 'required|string',
            'commentaire'      => 'nullable|string',
        ]);

        try {
            // 2. Charger la réservation
            $loc = Location::with(['client','voiture.categorie','options'])->findOrFail($id);

            if ($loc->statut === 'TERMINEE') {
                return response()->json(['message'=>'Cette réservation est déjà terminée.'], 400);
            }

            // 3. Déterminer et mettre à jour l’état de la voiture
            $voiture = $loc->voiture;
            $voiture->kilometrage   = $data['kilometrage'];
            $voiture->etat           = $this->determineEtatVoiture($data['etat_exterieur'], $data['etat_interieur']);
            $voiture->save();

            // 4. Mettre à jour la réservation
            $loc->date_retour         = $data['date_retour'];
            $loc->commentaire_retour  = $data['commentaire'];
            $loc->statut              = 'TERMINEE';
            $loc->save();

            // 5. Calculer et créer les avenants (pénalités)
            $avenants = $this->calculateAvenants($loc, $data);
            foreach ($avenants as $av) {
                Avenant::create($av);
            }

            // 6. Générer le PDF de retour
            $pdfPath = $this->generateRetourPdf($loc, $avenants);

            // 7. Enregistrer le document et envoyer l’email
            $doc = Document::create([
                'type'            => 'retour',
                'lien'            => $pdfPath,
                'reservation_id'  => $loc->id
            ]);
            Mail::to($loc->client->user->email)->send(new RetourVoitureMail($pdfPath));

            return response()->json([
                'message'=>'Retour enregistré avec succès.',
                'pdf_link'=>$pdfPath
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['message'=>'Réservation introuvable.'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message'=>'Erreur lors du traitement du retour.',
                'error'=>$e->getMessage()
            ], 500);
        }
    }

    /**
     * Détermine l’état final de la voiture.
     */
    protected function determineEtatVoiture(string $exterieur, string $interieur): string
    {
        // Par exemple : si très abîmée → EN_REPARATION, sinon s’il y a des dégâts → EN_MAINTENANCE
        if (stripos($exterieur,'réparation')!==false || stripos($interieur,'réparation')!==false) {
            return EtatVoiture::EN_REPARATION->value;
        }
        if (stripos($exterieur,'maintenance')!==false || stripos($interieur,'maintenance')!==false) {
            return EtatVoiture::EN_MAINTENANCE->value;
        }
        return EtatVoiture::DISPONIBLE->value;
    }

    /**
     * Calcule les avenants de pénalités.
     */
    protected function calculateAvenants(Location $loc, array $data): array
    {
        $avs = [];
        // Exemple : excès de kilométrage
        if ($data['kilometrage'] > $loc->voiture->kilometrage) {
            $diff = $data['kilometrage'] - $loc->voiture->kilometrage;
            $avs[] = [
                'reservation_id'=>$loc->id,
                'description'=>"Excès de kilométrage (+{$diff} km)",
                'montant'=> $diff * 0.10
            ];
        }
        // Exemple : plein pas refait
        if ($data['niveau_essence'] < 100) {
            $avs[] = [
                'reservation_id'=>$loc->id,
                'description'=>'Niveau d’essence insuffisant',
                'montant'=> 50
            ];
        }
        return $avs;
    }

    /**
     * Permet de téléchargé le PDF de retour d'une réservation
     */
    public function downloadRetourPdf(string $id)
    {
        // 1. Charger la réservation et vérifier le droit
        $loc = Location::with(['client','voiture.categorie','options'])
            ->findOrFail($id);

        // 2. Générer le HTML
        $html = view('pdf.retour_voiture', compact('loc'))->render();

        // 3. Générer le PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4','portrait');
        $dompdf->render();

        // 4. Retourner directement le stream
        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition',
                'attachment; filename="retour_reservation_'.$loc->id.'.pdf"');
    }


    /**
     * Supprime la réservation (elle est utilisée par exemple pour en annuler)
     */
    public function destroy(string $id)
    {
        try {
            $location = Location::with('voiture')->findOrFail($id);

            // 1. Interdire si date_debut dépassée
            if (new \DateTime($location->date_debut) <= new \DateTime()) {
                return response()->json([
                    'message' => 'La réservation ne peut plus être annulée (date de début dépassée).'
                ], 409);
            }

            // 2. Mettre à jour le statut
            $location->statut = 'ANNULEE';
            $location->save();

            // 3. Remettre la voiture en disponible
            $voiture = $location->voiture;
            $voiture->etat = 'DISPONIBLE';
            $voiture->save();

            return response()->json([
                'message' => 'Réservation annulée avec succès.'
            ]);
        }
        catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Réservation non trouvée.'], 404);
        }
        catch (\Exception $e) {
            return response()->json(['message' => 'Erreur serveur.'], 500);
        }
    }
}
