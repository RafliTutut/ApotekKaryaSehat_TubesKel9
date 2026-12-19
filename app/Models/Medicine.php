<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'stock',
        'requires_prescription',
        'image',
    ];

    protected $casts = [
        'requires_prescription' => 'boolean',
    ];
}