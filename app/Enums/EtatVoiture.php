<?php

namespace App\Enums;

enum EtatVoiture: string
{
    case DISPONIBLE = 'DISPONIBLE';
    case RESERVEE = 'RESERVEE';
    case EN_LOCATION = 'EN_LOCATION';
    case EN_MAINTENANCE = 'EN_MAINTENANCE';
    case EN_REPARATION = 'EN_REPARATION';
}
