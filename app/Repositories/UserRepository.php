<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class UserRepository
{
    public function getPlanners()
    {
        return DB::table('users')
            ->where('role', '=', 'planner')
            ->where('deleted_at', '=', null)
            ->orderBy('created_at', 'asc')
            ->get();
    }
}
