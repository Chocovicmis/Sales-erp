<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Master extends Model
{
    protected $fillable = [
        'type',
        'value',
        'sort_order',
        'is_active',
    ];
}