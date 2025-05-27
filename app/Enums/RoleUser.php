<?php

namespace App\Enums;

enum RoleUser: string
{
    case CLIENT = 'CLIENT';
    case AGENT = 'AGENT';

    case ADMIN = 'ADMIN';
}
