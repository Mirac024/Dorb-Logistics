<?php

namespace App\Enum;

enum Roles: string
{
    case CUSTOMER = 'customer';
    case PLANNER = 'planner';

    case Driver = 'Driver';

    case ADMIN = 'admin';
}
