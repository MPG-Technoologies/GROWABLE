<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'shop_id', 'event_type', 'source', 'medium', 'session_id', 'ip_address', 'user_agent', 'created_at',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
