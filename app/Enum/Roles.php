<?php

namespace App\Enum;

enum Roles: string
{
    case PLANNER = 'planner';

    case Driver = 'Driver';

    case ADMIN = 'admin';
}
