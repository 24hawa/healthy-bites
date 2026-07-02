<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DietPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'features',
        'badge_color'
    ];

    protected $casts = [
        'features' => 'array',
    ];
    
    // 🌟 FIXED: Removed the self-referencing dietPlan() relationship.
    // If you want to see meals inside a diet plan later, use this instead:
    public function meals()
    {
        return $this->hasMany(Meal::class, 'diet_plan_id');
    }
}