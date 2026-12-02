<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $table = 'countries';

    protected $fillable = [
        'iso_code',
        'country_name',
        'flag',
        'phone_code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function operators(): HasMany
    {
        return $this->hasMany(Operator::class, 'country_id');
    }

    public function configurations(): HasMany
    {
        return $this->hasMany(VpnConfiguration::class, 'country_code', 'iso_code');
    }
}
