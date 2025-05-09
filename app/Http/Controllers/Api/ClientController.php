<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Dotenv\Exception\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Client::query();


            if ($request->has('nom')) {
                $query->where('nom', 'LIKE', '%' . $request->nom . '%');
            }

            if ($request->has('prenom')) {
                $query->where('prenom', 'LIKE', '%' . $request->prenom . '%');
            }

            if ($request->has('email')) {
                $query->where('email', 'LIKE', '%' . $request->email . '%');
            }

            if ($request->has('telephone')) {
                $query->where('telephone', 'LIKE', '%' . $request->telephone . '%');
            }

            if ($request->has('location_id')) {
                $query->whereHas('locations', function (Builder $query) use ($request) {
                    $query->where('id_location', $request->location_id);
                });
            }

            $clients = $query->get();

            return response()->json([
                'message' => 'Liste des clients récupérée avec succès.',
                'clients' => $clients,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des clients.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a User account and associate it with an existing Client.
     * Also generates an API token for the new User.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the client.
     * @return \Illuminate\Http\JsonResponse
     */
    public function createAuthUser(Request $request, int $id): JsonResponse
    {
        try {
            $request->validate([
                'email' => 'required|string|email|max:255|unique:users,email',
                'mot_de_passe' => 'required|string|min:8',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $e->errors(),
            ], 422);
        }
        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client non trouvé.',
            ], 404);
        }

        if ($client->id_user !== null) {
            return response()->json([
                'message' => 'Ce client a déjà un compte utilisateur associé.',
            ], 409);
        }

        try {
            $user = new User();
            $user->name = $client->prenom . ' ' . $client->nom;
            $user->email = $request->email;
            $user->password = Hash::make($request->mot_de_passe);
            $user->role = 'CLIENT';
            $user->assignRole("Client");
            $user->save();



            $client->id_user = $user->id_user;
            $client->save();
            $token = $user->createToken('api_token')->plainTextToken;

            return response()->json([
                'message' => 'Compte utilisateur créé et associé au client avec succès.',
                'user' => $user,
                'client' => $client,
                'token' => $token,
            ], 201);
        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Une erreur est survenue lors de la création du compte utilisateur.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update facture information for a specific client.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the client.
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateFactureInfo(Request $request, int $id): JsonResponse
    {
        try {
            $request->validate([
                'adresse_de_facturation' => 'required|string|max:255',
                'code_postal' => 'required|string|max:10',
                'ville' => 'required|string|max:255',
                'pays' => 'required|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $e->errors(),
            ], 422);
        }

        $client = Client::find($id);
        if (!$client) {
            return response()->json([
                'message' => 'Client non trouvé.',
            ], 404);
        }
        try {
            $client->adresse_facturation = $request->adresse_de_facturation;
            $client->code_postal_facturation = $request->code_postal;
            $client->ville_facturation = $request->ville;
            $client->pays_facturation = $request->pays;

            $client->save();

            return response()->json([
                'message' => 'Informations de facturation mises à jour avec succès.',
                'client' => $client,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la mise à jour des informations de facturation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Add or update conductor information for a specific client.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the client.
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateConductorInfo(Request $request, int $id): JsonResponse
    {
        try {
            $request->validate([
                'date_naissance' => 'required|date',
                'numero_permis' => 'required|string|max:50|unique:clients,num_permis,' . $id . ',id_client', // Validation unique, ignorer le client actuel
                'date_permis' => 'required|date',
                'pays_permis' => 'required|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $e->errors(),
            ], 422);
        }

        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client non trouvé.',
            ], 404); // Code 404 Not Found
        }

        try {
            $client->date_naissance = $request->date_naissance;
            $client->num_permis = $request->numero_permis;
            $client->date_delivrance_permis = $request->date_permis;
            $client->pays_delivrance_permis = $request->pays_permis;

            $client->save();

            return response()->json([
                'message' => 'Informations du conducteur mises à jour avec succès.',
                'client' => $client,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la mise à jour des informations du conducteur.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom'             => 'required|string|max:255',
                'prenom'          => 'required|string|max:255',
                'adresse'         => 'required|string|max:255',
                'code_postal'     => 'required|string|max:10',
                'ville'           => 'required|string|max:255',
                'pays'            => 'required|string|max:255',
                'telephone'       => 'required|string|max:20',
                'date_naissance'  => 'required|date',
                'email_contact'   => 'required|string|email|max:255|unique:clients,email_contact',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation error',
                'errors'  => $e->errors(),
            ], 422);
        }

        try {
            $client = new Client();
            $client->nom                  = $request->nom;
            $client->prenom               = $request->prenom;
            $client->adresse              = $request->adresse;
            $client->code_postal          = $request->code_postal;
            $client->ville                = $request->ville;
            $client->pays                 = $request->pays;
            $client->telephone            = $request->telephone;
            $client->date_naissance       = $request->date_naissance;
            $client->email_contact        = $request->email_contact;     // ← correct !
            // les autres champs optionnels si besoin...
            $client->save();

            return response()->json([
                'message' => 'Client créé avec succès.',
                'client'  => $client,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating client',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            // Charge le client avec sa relation user
            $client = Client::with('user')->findOrFail($id);

            // Récupère l'utilisateur authentifié (ou null)
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'message' => 'Non authentifié.',
                ], 401);
            }

            // Vérifie l'autorisation : Admin, Agent ou le client lui-même
            $isAuthorized = match (true) {
                $user->role->value === 'ADMIN',
                    $user->role->value === 'AGENT' => true,
                $user->role->value === 'CLIENT' && optional($user->client)->id_client === $client->id_client => true,
                default => false,
            };

            if (! $isAuthorized) {
                return response()->json([
                    'message' => 'Accès non autorisé à ce client.',
                ], 403);
            }

            // Tout est bon, on renvoie le client
            return response()->json([
                'message' => 'Informations du client récupérées avec succès.',
                'client' => $client,
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Client non trouvé.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des informations du client.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
    Update general information for a specific client.*
    @param  \Illuminate\Http\Request  $request
    @param  string  $id  The ID of the client.
    @return \Illuminate\Http\JsonResponse*/
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'nom' => 'sometimes|required|string|max:255',
                'prenom' => 'sometimes|required|string|max:255',
                'adresse' => 'sometimes|required|string|max:255',
                'code_postal' => 'sometimes|required|string|max:10',
                'ville' => 'sometimes|required|string|max:255',
                'pays' => 'sometimes|required|string|max:255',
                'telephone' => 'sometimes|required|string|max:20',
                'email' => 'sometimes|required|string|email|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation.',
                'errors' => $e->errors(),
            ], 422);
        }

        $client = Client::find($id);

        if (!$client) {
            return response()->json([
                'message' => 'Client non trouvé.',
            ], 404);
        }

        try {
            if ($request->has('nom')) $client->nom = $request->nom;
            if ($request->has('prenom')) $client->prenom = $request->prenom;
            if ($request->has('adresse')) $client->adresse = $request->adresse;
            if ($request->has('code_postal')) $client->code_postal = $request->code_postal;
            if ($request->has('ville')) $client->ville = $request->ville;
            if ($request->has('pays')) $client->pays = $request->pays;
            if ($request->has('telephone')) $client->telephone = $request->telephone;
            if ($request->has('email')) $client->email_contact = $request->email;

            $client->save();

            return response()->json([
                'message' =>
                    'Informations du client mises à jour avec succès.',
                'client' => $client,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la mise à jour du client.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retrieve the details of the currently authenticated client.
     * Accessible only by authenticated users with the 'Client' role.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function showAuthenticatedClient(): JsonResponse
    {
        try {
            $user = Auth::user();

            // Charger le client avec les locations (+ voitures) et l'user
            $client = $user
                ->client()
                ->with([
                    'user',
                    'locations.voiture',
                ])
                ->firstOrFail();

            return response()->json([
                'message' => 'Informations du client connecté récupérées avec succès.',
                'client'  => $client,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Aucun enregistrement client trouvé pour l\'utilisateur connecté.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la récupération des informations du client connecté.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $client = Client::findOrFail($id);

            $client->delete();

            return response()->json([
                'message' => 'Client ' . $id . ' supprimé avec succès.',
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Client non trouvé.',
            ], 404);
        }
        catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue lors de la suppression du client.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
