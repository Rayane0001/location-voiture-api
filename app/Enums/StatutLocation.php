<?php

namespace App\Enums;

enum StatutLocation: string
{
    case CONFIRMEE = 'CONFIRMEE';
    case EN_COURS = 'EN_COURS';
    case TERMINEE = 'TERMINEE';
    case ANNULEE = 'ANNULEE';
}
