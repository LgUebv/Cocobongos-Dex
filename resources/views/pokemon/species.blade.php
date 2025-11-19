<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especie - {{ ucfirst($species['name']) }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .dex-panel {
            border: 6px solid;
        }
    </style>
</head>

<body class="min-h-screen">

@php
    /* ======================================
       DEFINICIÓN DE COLORES PARA LA ESPECIE
       ====================================== */
    $speciesColors = [
        'black'   => '#303030',
        'blue'    => '#3B88F8',
        'brown'   => '#A97458',
        'gray'    => '#8E8E8E',
        'green'   => '#4CAF50',
        'pink'    => '#FF9EC9',
        'purple'  => '#A55BFF',
        'red'     => '#E54343',
        'white'   => '#EDEDED',
        'yellow'  => '#F7D23E',
    ];

    $mainColor = $speciesColors[$species['color']['name']] ?? '#E54343';

    // función para oscurecer un color hex
    function darkHex($hex, $percent) {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $r = hexdec(substr($hex,0,2));
        $g = hexdec(substr($hex,2,2));
        $b = hexdec(substr($hex,4,2));

        $r = max(0, intval($r * (1 - $percent/100)));
        $g = max(0, intval($g * (1 - $percent/100)));
        $b = max(0, intval($b * (1 - $percent/100)));

        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }

    $colorDark = darkHex($mainColor, 20);
@endphp

<body class="min-h-screen" style="background: linear-gradient(135deg, {{ $mainColor }}, {{ $colorDark }});">

<div class="max-w-4xl mx-auto p-6">

    <!-- Regresar -->
    <a href="{{ url()->previous() }}"
       class="inline-flex items-center gap-2 text-white text-lg font-semibold mb-6 drop-shadow-lg">
        <span class="text-2xl">⬅</span> Regresar
    </a>

    <!-- Panel estilo Pokédex -->
    <div class="bg-white/90 backdrop-blur-xl dex-panel rounded-2xl shadow-2xl p-8"
         style="border-color: {{ $colorDark }};">

        <!-- Título -->
        <h1 class="text-5xl font-extrabold capitalize tracking-wide mb-6"
            style="color: {{ $colorDark }};">
            {{ $species['name'] }} <span class="text-gray-700 text-4xl">(Especie)</span>
        </h1>

        <!-- Datos principales -->
        <div class="bg-gray-100 rounded-xl p-4 shadow-inner border"
             style="border-color: {{ $mainColor }}">

            <p class="text-xl mb-2">
                <strong style="color: {{ $colorDark }}">Color:</strong>
                {{ $species['color']['name'] }}
            </p>

            <p class="text-xl">
                <strong style="color: {{ $colorDark }}">Hábitat:</strong>
                {{ $species['habitat']['name'] ?? 'Desconocido' }}
            </p>
        </div>

        <!-- Descripción -->
        <h2 class="text-3xl font-bold mt-10 mb-3" style="color: {{ $colorDark }}">
            Descripción Pokédex
        </h2>

        <p class="italic text-gray-700 bg-gray-100 p-4 rounded-xl shadow-inner leading-relaxed border"
           style="border-color: {{ $mainColor }}">
            {{
                collect($species['flavor_text_entries'])
                    ->firstWhere('language.name', 'es')['flavor_text']
            }}
        </p>

        <!-- Divider -->
        <div class="my-10 h-1 rounded-full" style="background: {{ $colorDark }}"></div>

        <!-- Evolución -->
        <h2 class="text-3xl font-bold mb-6" style="color: {{ $colorDark }}">
            Cadena evolutiva
        </h2>

        @php
            $chain = $evolution['chain'];

            function getPokeId($url) {
                return intval(basename(rtrim($url, '/')));
            }

            function evoCard($speciesName, $speciesUrl, $color, $dark) {
                $id = getPokeId($speciesUrl);
                $img = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png";

                return "
                    <a href='/pokemon/$id'
                       class='flex items-center gap-4 bg-gray-100 hover:bg-gray-200 transition border rounded-xl p-3 shadow'
                       style='border-color: $dark'>
                        <img src='$img' class='w-16 h-16 drop-shadow-lg'>
                        <span class='capitalize font-bold text-xl' style='color: $dark'>
                            $speciesName
                        </span>
                    </a>
                ";
            }
        @endphp

        <!-- Evolutions visual tree -->
        <div class="space-y-6">

            <!-- Nivel 1 -->
            <div class="ml-2">
                {!! evoCard(
                    $chain['species']['name'],
                    $chain['species']['url'],
                    $mainColor,
                    $colorDark
                ) !!}
            </div>

            <!-- Nivel 2 -->
            @foreach ($chain['evolves_to'] as $evo1)
                <div class="ml-10">
                    <span class="text-3xl">↳</span>
                    <div class="ml-4">
                        {!! evoCard(
                            $evo1['species']['name'],
                            $evo1['species']['url'],
                            $mainColor,
                            $colorDark
                        ) !!}
                    </div>
                </div>

                <!-- Nivel 3 -->
                @foreach ($evo1['evolves_to'] as $evo2)
                    <div class="ml-20">
                        <span class="text-3xl">↳</span>
                        <div class="ml-4">
                            {!! evoCard(
                                $evo2['species']['name'],
                                $evo2['species']['url'],
                                $mainColor,
                                $colorDark
                            ) !!}
                        </div>
                    </div>
                @endforeach

            @endforeach
        </div>
    </div>
</div>

</body>
</html>
