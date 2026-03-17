<?php

namespace App\Enum;

enum Roles: string
{
    case PLANNER = 'planner';

    case ADMIN = 'admin';

    case CUSTOMER = 'customer';
}
