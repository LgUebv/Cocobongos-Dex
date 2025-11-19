<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokemonController;

// Página principal - Lista de pokémon
Route::get('/', [PokemonController::class, 'index'])->name('pokedex');

// Detalles de un pokémon
Route::get('/pokemon/{name}', [PokemonController::class, 'show']);

// Detalles de su especie
Route::get('/species/{id}', [PokemonController::class, 'species']);
