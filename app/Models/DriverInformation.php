<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverInformation extends Model
{
    protected $fillable = [
        'user_id',
        'license'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}