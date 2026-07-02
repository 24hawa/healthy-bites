<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Meal extends Model
{
    protected $fillable = [
        'name', 'price', 'category', 'calories', 'protein', 
        'carbs', 'fat', 'description', 'tags', 'diet_plan_id', 'image'
    ];

    /**
     * 🌟 ADD THIS MATRIX: Converts arrays to JSON strings natively for PostgreSQL
     */
    protected $casts = [
        'tags' => 'array', 
    ];

    public function dietPlan(): BelongsTo
    {
        return $this->belongsTo(DietPlan::class, 'diet_plan_id');
    }
}