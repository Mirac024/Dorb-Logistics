<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyAddress extends Model
{
    public function address()
    {
        return $this->belongsTo(Address::class);
    }
}
