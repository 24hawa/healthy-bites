<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',           // Added
        'description',
        'price',
        'billing_period', // Changed from duration_days
        'features',       // Added
    ];

    /**
     * The attributes that should be cast.
     * This automatically turns the features JSON string into a clean PHP array!
     */
    protected $casts = [
        'features' => 'array',
    ];
}