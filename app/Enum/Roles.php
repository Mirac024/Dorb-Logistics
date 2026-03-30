<?php

namespace App\Enum;

enum Roles: string
{
    case CUSTOMER = 'customer';

    case PLANNER = 'planner';

    case DRIVER = 'Driver';

    case ADMIN = 'admin';
}
