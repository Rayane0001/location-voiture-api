<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Contrat de Retrait - Réservation {{ $retrait->location->id_location }}</title>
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
        .details p {
            margin: 5px 0;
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
    </style>
</head>
<body>

<h1>Contrat de Retrait du Véhicule</h1>
<h2>Réservation #{{ $retrait->location->id_location }}</h2>

<div class="section">
    <div class="section-title">Informations Générales</div>
    <div class="details">
        <p><span class="text-bold">ID Retrait :</span> {{ $retrait->id_retrait }}</p>
        <p><span class="text-bold">Date et Heure de Retrait :</span> {{ \Carbon\Carbon::parse($retrait->date_retrait)->format('d/m/Y H:i') }}</p>
        <p><span class="text-bold">Agence de Départ :</span> {{ $retrait->location->agenceDepart->nom ?? 'N/A' }}</p>
        <p><span class="text-bold">Date de Réservation :</span> {{ \Carbon\Carbon::parse($retrait->location->date_reservation)->format('d/m/Y H:i') }}</p>
        <p><span class="text-bold">Période de Location :</span> Du {{ \Carbon\Carbon::parse($retrait->location->date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($retrait->location->date_fin)->format('d/m/Y') }}</p>
        <p><span class="text-bold">Montant Estimé :</span> {{ number_format($retrait->location->montant_total_estime, 2, ',', ' ') }} €</p>
    </div>
</div>

<div class="section">
    <div class="section-title">Informations Client</div>
    <div class="details">
        @if($retrait->location->client)
            <p><span class="text-bold">Nom :</span> {{ $retrait->location->client->nom ?? '' }}</p>
            <p><span class="text-bold">Prénom :</span> {{ $retrait->location->client->prenom ?? '' }}</p>
            <p><span class="text-bold">Email :</span> {{ $retrait->location->client->email ?? '' }}</p>
            <p><span class="text-bold">Téléphone :</span> {{ $retrait->location->client->telephone ?? '' }}</p>
            <p><span class="text-bold">Adresse :</span> {{ $retrait->location->client->adresse ?? '' }}, {{ $retrait->location->client->code_postal ?? '' }} {{ $retrait->location->client->ville ?? '' }}, {{ $retrait->location->client->pays ?? '' }}</p>
            <p><span class="text-bold">N° Permis :</span> {{ $retrait->location->client->num_permis ?? '' }} (Délivré le {{ \Carbon\Carbon::parse($retrait->location->client->date_delivrance_permis ?? null)->format('d/m/Y') ?? 'N/A' }} en {{ $retrait->location->client->pays_delivrance_permis ?? '' }})</p>
        @else
            <p>Informations client non disponibles.</p>
        @endif
    </div>
</div>

<div class="section">
    <div class="section-title">Informations Véhicule</div>
    <div class="details">
        @if($retrait->location->voiture)
            <p><span class="text-bold">Marque :</span> {{ $retrait->location->voiture->marque ?? '' }}</p>
            <p><span class="text-bold">Modèle :</span> {{ $retrait->location->voiture->modele ?? '' }}</p>
            <p><span class="text-bold">Immatriculation :</span> {{ $retrait->location->voiture->immatriculation ?? '' }}</p>
            <p><span class="text-bold">Catégorie :</span> {{ $retrait->location->voiture->categorie->libelle ?? 'N/A' }}</p>
            <p><span class="text-bold">Kilométrage Véhicule (Départ) :</span> {{ $retrait->kilometrage }} km</p>
            <p><span class="text-bold">Niveau Essence (Départ) :</span> {{ $retrait->niveau_essence }} %</p>
            <p><span class="text-bold">État Général (Départ) :</span> {{ $retrait->etat_general_depart->value ?? 'Non spécifié' }}</p>
        @else
            <p>Informations véhicule non disponibles.</p>
        @endif
    </div>
</div>

<div class="section">
    <div class="section-title">Conditions du Véhicule au Départ</div>
    <div class="details">
        <p><span class="text-bold">État Extérieur :</span> {{ $retrait->etat_exterieur ?? 'Non spécifié' }}</p>
        <p><span class="text-bold">État Intérieur :</span> {{ $retrait->etat_interieur ?? 'Non spécifié' }}</p>
        <p><span class="text-bold">Commentaires :</span> {{ $retrait->commentaire ?? 'Aucun' }}</p>
    </div>
</div>

@if($retrait->location->garantie)
    <div class="section">
        <div class="section-title">Garantie Sélectionnée</div>
        <div class="details">
            <p><span class="text-bold">Nom :</span> {{ $retrait->location->garantie->nom ?? 'N/A' }}</p>
            <p><span class="text-bold">Tarif Journalier :</span> {{ number_format($retrait->location->garantie->tarif_journalier ?? 0, 2, ',', ' ') }} €</p>
            <p><span class="text-bold">Description :</span> {{ $retrait->location->garantie->description ?? 'N/A' }}</p>
        </div>
    </div>
@endif

@if($retrait->location->options->count() > 0)
    <div class="section">
        <div class="section-title">Options Supplémentaires</div>
        <div class="details">
            <ul>
                @foreach($retrait->location->options as $option)
                    <li>{{ $option->nom ?? 'Option sans nom' }} ({{ number_format($option->tarif_journalier ?? 0, 2, ',', ' ') }} €/jour) - {{ $option->description ?? 'Aucune description' }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="signatures">
    <div class="signature-box">
        Signature du Client
        <br><br><br> {{ $retrait->location->client->prenom ?? '' }} {{ $retrait->location->client->nom ?? '' }}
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
