<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyInfo extends Model
{
    protected $fillable = [
        'name',
        'history',
        'vision',
        'address',
        'opening_hours',
        'phone',
        'whatsapp_number',
    ];
}