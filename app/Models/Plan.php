<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'monthly_price_centavos', 'yearly_discount_percent', 'features', 'is_active'];

    protected function casts(): array
    {
        return ['features' => 'array', 'is_active' => 'boolean'];
    }

    public function yearlyPriceCentavos(): int
    {
        $yearly = $this->monthly_price_centavos * 12;

        return (int) round($yearly * (1 - ($this->yearly_discount_percent / 100)));
    }
}
