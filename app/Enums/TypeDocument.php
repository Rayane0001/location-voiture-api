<?php

namespace App\Enums;

enum TypeDocument: string
{
    case FACTURE_PROVISOIRE = 'FACTURE_PROVISOIRE';
    case CONTRAT_RETRAIT = 'CONTRAT_RETRAIT';
    case ETAT_RETOUR = 'ETAT_RETOUR';
    case FACTURE_FINALE = 'FACTURE_FINALE';
}
