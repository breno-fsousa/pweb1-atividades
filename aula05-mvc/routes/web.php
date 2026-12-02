<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'MotorPrime: sistema de gestão de ordens de serviço da oficina mecânica';
});

Route::get('/contato', function () {
    return view('contato');
});