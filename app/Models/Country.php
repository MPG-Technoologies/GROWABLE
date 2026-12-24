<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = ['name', 'iso_code'];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }
}
