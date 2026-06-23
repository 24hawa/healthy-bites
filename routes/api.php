<?php

use Illuminate\Support\Facades\Route;

Route::get('/meals', function () {
    return response()->json([
        [
            'name' => 'Protein Shake',
            'calories' => 250
        ],
        [
            'name' => 'Wholemeal Egg Sandwich',
            'calories' => 320
        ]
    ]);
});