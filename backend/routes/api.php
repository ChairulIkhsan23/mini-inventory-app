<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'API Mini Inventory is running!',
        'status' => 'success'
    ]);
});