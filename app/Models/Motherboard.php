<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motherboard extends Model
{
    protected $fillable = [
        'name',
        'socket',
        'ram_type',
        'ram_slots',
        'storage_interface',
        'price',
    ];

    protected $casts = [
        'ram_slots' => 'integer',
        'price' => 'decimal:2',
    ];
}
