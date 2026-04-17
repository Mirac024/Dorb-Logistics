<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverInformation extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'licenses',
        'license_number',
        'license_expiry_date',
    ];

    protected $casts = [
        'licenses' => 'array',
        'license_expiry_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hasLicense(string $type): bool
    {
        return in_array($type, $this->licenses ?? []);
    }

    public function isLicenseValid(): bool
    {
        if (!$this->license_expiry_date) {
            return false;
        }
        return $this->license_expiry_date->isFuture();
    }

    public function isEligibleToWork(): bool
    {
        return $this->hasLicense('B') && $this->isLicenseValid();
    }

    public function canTowTrailer(): bool
    {
        return $this->hasLicense('BE');
    }
}
