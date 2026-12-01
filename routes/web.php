<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\OrderController;

Route::get('/', function () {
    return view('welcome');
});
