<?php

use Illuminate\Support\Facades\Route;

Route::fallback(function() {
    return response()->json([
        'status' => '403',
        'message' => 'Erro'
    ]);
});