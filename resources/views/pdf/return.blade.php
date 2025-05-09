{{-- resources/views/pdf/return.blade.php --}}
    <!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Contrat de Retour et Avenants - Réservation {{ $retour->location->id_location }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            margin: 20px;
        }
        h1, h2, h3 {
            text-align: center;
            color: #333;
        }
        .section {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #eee;
            border-radius: 5px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .details p, .details ul {
            margin: 5px 0;
        }
        .details ul {
            padding-left: 20px;
        }
        .signatures {
            margin-top: 40px;
            display: flex;
            justify-content: space-around;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 20px;
        }
        .text-bold {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .total-penalties {
            font-size: 16px;
            font-weight: bold;
            text-align: right;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<h1>Contrat de Retour du Véhicule et Avenants</h1>
<h2>Réservation #{{ $retour->location->id_location }}</h2>

<div class="section">
    <div class="section-title">Informations Générales</div>
    <div class="details">
        <p><span class="text-bold">ID Retour :</span> {{ $retour->id_retour }}</p>
        <p><span class="text-bold">Date et Heure de Retour :</span> {{ \Carbon\Carbon::parse($retour->date_retour)->format('d/m/Y H:i') }}</p>
        <p><span class="text-bold">Agence de Retour :</span> {{ $retour->location->agenceRetour->nom ?? 'N/A' }}</p>
        <p><span class="text-bold">Période de Location Prévue :</span> Du {{ \Carbon\Carbon::parse($retour->location->date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($retour->location->date_fin)->format('d/m/Y') }}</p>
        <p><span class="text-bold">Statut de la Réservation (Fin) :</span> {{ $retour->location->statut->value ?? 'N/A' }}</p> {{-- Devrait être TERMINÉE --}}
    </div>
</div>

<div class="section">
    <div class="section-title">Informations Client</div>
    <div class="details">
        @if($retour->location->client)
            <p><span class="text-bold">Nom Complet :</span> {{ $retour->location->client->prenom ?? '' }} {{ $retour->location->client->nom ?? '' }}</p>
            <p><span class="text-bold">Email :</span> {{ $retour->location->client->email ?? '' }}</p>
            <p><span class="text-bold">Téléphone :</span> {{ $retour->location->client->telephone ?? '' }}</p>
            {{-- Ajoutez d'autres détails client si nécessaire --}}
        @else
            <p>Informations client non disponibles.</p>
        @endif
    </div>
</div>

<div class="section">
    <div class="section-title">Informations Véhicule</div>
    <div class="details">
        @if($retour->location->voiture)
            <p><span class="text-bold">Marque :</span> {{ $retour->location->voiture->marque ?? '' }}</p>
            <p><span class="text-bold">Modèle :</span> {{ $retour->location->voiture->modele ?? '' }}</p>
            <p><span class="text-bold">Immatriculation :</span> {{ $retour->location->voiture->immatriculation ?? '' }}</p>
            <p><span class="text-bold">Catégorie :</span> {{ $retour->location->voiture->categorie->libelle ?? 'N/A' }}</p> {{-- Assumant relation 'categorie' sur Voiture --}}
            <p><span class="text-bold">État Final du Véhicule :</span> {{ $retour->location->voiture->etat->value ?? 'N/A' }}</p> {{-- L'état de la voiture après le retour --}}
        @else
            <p>Informations véhicule non disponibles.</p>
        @endif
    </div>
</div>

<div class="section">
    <div class="section-title">Conditions du Véhicule au Départ (d'après Retrait)</div>
    <div class="details">
        @if($retour->location->retrait)
            <p><span class="text-bold">Date et Heure Départ :</span> {{ \Carbon\Carbon::parse($retour->location->retrait->date_heure_retrait)->format('d/m/Y H:i') ?? 'N/A' }}</p>
            <p><span class="text-bold">Kilométrage Départ :</span> {{ $retour->location->retrait->kilometrage_depart ?? 'N/A' }} km</p>
            <p><span class="text-bold">Niveau Essence Départ :</span> {{ $retour->location->retrait->niveau_carburant_depart ?? 'N/A' }} %</p>
            <p><span class="text-bold">État Général Départ :</span> {{ $retour->location->retrait->etat_general_depart->value ?? 'N/A' }}</p>
            <p><span class="text-bold">Description Extérieur Départ :</span> {{ $retour->location->retrait->etat_exterieur ?? 'Non spécifié' }}</p>
            <p><span class="text-bold">Description Intérieur Départ :</span> {{ $retour->location->retrait->etat_interieur ?? 'Non spécifié' }}</p>
            <p><span class="text-bold">Commentaires Départ :</span> {{ $retour->location->retrait->observations_depart ?? 'Aucun' }}</p>
        @else
            <p>Informations de retrait non disponibles.</p>
        @endif
    </div>
</div>

<div class="section">
    <div class="section-title">Conditions du Véhicule au Retour</div>
    <div class="details">
        <p><span class="text-bold">Date et Heure Retour :</span> {{ \Carbon\Carbon::parse($retour->date_retour)->format('d/m/Y H:i') }}</p>
        <p><span class="text-bold">Kilométrage Retour :</span> {{ $retour->kilometrage_retour }} km</p>
        <p><span class="text-bold">Distance Parcourue :</span> {{ $retour->kilometrage_retour - ($retour->location->retrait->kilometrage_depart ?? 0) }} km</p> {{-- Calcul simple si retrait existe --}}
        <p><span class="text-bold">Niveau Essence Retour :</span> {{ $retour->niveau_carburant_retour }} %</p>
        <p><span class="text-bold">État Général Retour :</span> {{ $retour->etat_general_retour->value ?? 'Non spécifié' }}</p>
        <p><span class="text-bold">Description Extérieur Retour :</span> {{ $retour->etat_exterieur_retour ?? 'Non spécifié' }}</p>
        <p><span class="text-bold">Description Intérieur Retour :</span> {{ $retour->etat_interieur_retour ?? 'Non spécifié' }}</p>
        <p><span class="text-bold">Commentaires Retour :</span> {{ $retour->observations_retour ?? 'Aucun' }}</p>
    </div>
</div>


<div class="section">
    <div class="section-title">Garantie et Options Sélectionnées</div>
    <div class="details">
        @if($retour->location->garantie)
            <p><span class="text-bold">Garantie :</span> {{ $retour->location->garantie->nom ?? 'N/A' }} ({{ number_format($retour->location->garantie->tarif_journalier ?? 0, 2, ',', ' ') }} €/jour)</p>
        @else
            <p><span class="text-bold">Garantie :</span> Aucune</p>
        @endif

        @if($retour->location->options->count() > 0)
            <p><span class="text-bold">Options :</span></p>
            <ul>
                @foreach($retour->location->options as $option)
                    <li>{{ $option->nom ?? 'Option sans nom' }} ({{ number_format($option->tarif_journalier ?? 0, 2, ',', ' ') }} €/jour)</li>
                @endforeach
            </ul>
        @else
            <p><span class="text-bold">Options :</span> Aucune</p>
        @endif
    </div>
</div>


<div class="section">
    <div class="section-title">Avenants (Pénalités)</div>
    <div class="details">
        @if($retour->location->avenants->count() > 0)
            <table>
                <thead>
                <tr>
                    <th>Description</th>
                    <th>Montant (€)</th>
                </tr>
                </thead>
                <tbody>
                @php
                    $totalPenalties = 0;
                @endphp
                @foreach($retour->location->avenants as $avenant)
                    <tr>
                        <td>{{ $avenant->description }}</td>
                        <td>{{ number_format($avenant->montant, 2, ',', ' ') }}</td>
                    </tr>
                    @php
                        $totalPenalties += $avenant->montant;
                    @endphp
                @endforeach
                </tbody>
            </table>
            <div class="total-penalties">
                Montant Total Avenants : {{ number_format($totalPenalties, 2, ',', ' ') }} €
            </div>
        @else
            <p>Aucun avenant ni pénalité appliqué(e).</p>
        @endif
    </div>
</div>


<div class="signatures">
    <div class="signature-box">
        Signature du Client
        <br><br><br> {{ $retour->location->client->prenom ?? '' }} {{ $retour->location->client->nom ?? '' }}
    </div>
    <div class="signature-box">
        Signature de l'Agent
        <br><br><br>

    </div>
</div>

<div style="margin-top: 50px; text-align: center; font-size: 10px; color: #666;">
    Document généré le {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>
