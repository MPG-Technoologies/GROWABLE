<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $table = 'offers';

    protected $fillable = ['shop_id', 'title', 'description', 'valid_from', 'valid_until', 'status'];
}
