<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Models\Platillo;

Route::get('/menu', function () {
    $platillos   = Platillo::all();
    $categorias  = Platillo::distinct()->pluck('categoria');
    $disponibles = Platillo::where('disponible', true)->count();
    $total       = $platillos->count();

    return view('platillos', compact('platillos', 'categorias', 'disponibles', 'total'));
});