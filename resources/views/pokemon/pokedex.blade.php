<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokedex</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-b from-red-600 to-red-800 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-10">

        <h1 class="text-5xl font-extrabold text-white text-center mb-10 drop-shadow-lg">
            Pokédex
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($pokemons as $pokemon)
                <a href="/pokemon/{{ strtolower($pokemon['name']) }}"
                   class="group block">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden
                               transform transition-all duration-200 group-hover:scale-105 group-hover:shadow-2xl">

                        <div class="bg-gray-100">
                            <img src="{{ $pokemon['image'] }}"
                                 alt="{{ $pokemon['name'] }}"
                                 class="w-full h-48 object-contain p-4">
                        </div>

                        <div class="p-4">
                            <h2 class="text-2xl font-bold capitalize mb-2 text-gray-800">
                                {{ $pokemon['name'] }}
                            </h2>

                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach ($pokemon['types'] as $type)
                                    <span class="px-3 py-1 text-sm font-semibold text-white rounded-full
                                        @switch($type)
                                            @case('fire') bg-red-500 @break
                                            @case('water') bg-blue-500 @break
                                            @case('grass') bg-green-500 @break
                                            @case('electric') bg-yellow-400 text-black @break
                                            @case('ice') bg-cyan-300 text-black @break
                                            @case('fighting') bg-orange-700 @break
                                            @case('poison') bg-purple-500 @break
                                            @case('ground') bg-yellow-800 @break
                                            @case('flying') bg-indigo-300 text-black @break
                                            @case('psychic') bg-pink-500 @break
                                            @case('bug') bg-lime-600 @break
                                            @case('rock') bg-yellow-700 @break
                                            @case('ghost') bg-indigo-700 @break
                                            @case('dragon') bg-purple-700 @break
                                            @case('dark') bg-gray-800 @break
                                            @case('steel') bg-gray-400 text-black @break
                                            @case('fairy') bg-pink-300 text-black @break
                                            @default bg-gray-500
                                        @endswitch
                                    ">
                                        {{ ucfirst($type) }}
                                    </span>
                                @endforeach
                            </div>

                            <p class="text-gray-600 text-sm">
                                Altura: <span class="font-semibold">{{ $pokemon['height']/10 }} m</span>
                                <br>
                                Peso: <span class="font-semibold">{{ $pokemon['weight']/10 }} kg</span>
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

    </div>
</body>
</html>
