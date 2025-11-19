<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    public function index()
    {
        // Para aumentar el número de pokémon, cambiar el parámetro 'limit' en la URL
        $response = Http::get('https://pokeapi.co/api/v2/pokemon?limit=50');

        $list = $response->json()['results'];

        $pokemons = [];

        // Para cada pokémon, traer sus detalles
        foreach ($list as $item) {
            $details = Http::get($item['url'])->json();

            $pokemons[] = [
                'name' => $details['name'],
                'image' => $details['sprites']['other']['official-artwork']['front_default'],
                'types' => array_map(
                    fn($t) => $t['type']['name'],
                    $details['types']
                ),
                'height' => $details['height'],
                'weight' => $details['weight'],
            ];
        }

        return view('pokemon.pokedex', compact('pokemons'));
    }

    public function show($name)
    {
        // Obtener detalles del pokemon
        $pokemon = Http::get("https://pokeapi.co/api/v2/pokemon/$name")->json();

        // Obtener species (nivel 3)
        $speciesUrl = $pokemon['species']['url'];
        $species = Http::get($speciesUrl)->json();

        return view('pokemon.show', compact('pokemon', 'species'));
    }

    public function species($id)
    {
        // Obtener species
        $species = Http::get("https://pokeapi.co/api/v2/pokemon-species/$id")->json();

        // Obtener cadena evolutiva
        $evoUrl = $species['evolution_chain']['url'];
        $evolution = Http::get($evoUrl)->json();

        return view('pokemon.species', compact('species', 'evolution'));
    }
}
