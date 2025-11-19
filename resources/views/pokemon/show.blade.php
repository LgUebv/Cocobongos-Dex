<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($pokemon['name']) }} - Pokédex</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Fondos por tipo (fallbacks) */
        .type-fire    { background-color: #F08030; }
        .type-water   { background-color: #6890F0; }
        .type-grass   { background-color: #78C850; }
        .type-electric{ background-color: #F8D030; color: #222; }
        .type-psychic { background-color: #F85888; }
        .type-ice     { background-color: #98D8D8; color: #222; }
        .type-dragon  { background-color: #7038F8; }
        .type-dark    { background-color: #705848; }
        .type-fairy   { background-color: #EE99AC; color: #222; }
        .type-normal  { background-color: #A8A878; }
        .type-fighting{ background-color: #C03028; }
        .type-flying  { background-color: #A890F0; }
        .type-poison  { background-color: #A040A0; }
        .type-ground  { background-color: #E0C068; color: #222; }
        .type-rock    { background-color: #B8A038; }
        .type-bug     { background-color: #A8B820; color: #222; }
        .type-steel   { background-color: #B8B8D0; color: #222; }
        .type-ghost   { background-color: #705898; }
        /* Estilos generales de las barras */
        .stat-bar-outer {
            border-radius: 9999px; /* fully rounded */
            padding: 3px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.12) inset;
        }
        .stat-bar-inner {
            height: 14px;
            border-radius: 9999px;
            transition: width 400ms ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }
        .stat-label {
            text-transform: capitalize;
        }
    </style>
</head>

<body class="min-h-screen">

    @php
        // Mapping por tipo a color hex (usamos para barras)
        $typeColors = [
            'fire' => '#F08030',
            'water' => '#6890F0',
            'grass' => '#78C850',
            'electric' => '#F8D030',
            'psychic' => '#F85888',
            'ice' => '#98D8D8',
            'dragon' => '#7038F8',
            'dark' => '#705848',
            'fairy' => '#EE99AC',
            'normal' => '#A8A878',
            'fighting' => '#C03028',
            'flying' => '#A890F0',
            'poison' => '#A040A0',
            'ground' => '#E0C068',
            'rock' => '#B8A038',
            'bug' => '#A8B820',
            'steel' => '#B8B8D0',
            'ghost' => '#705898',
        ];

        // Obtén el tipo principal (primer tipo)
        $primaryType = $pokemon['types'][0]['type']['name'] ?? 'normal';
        $primaryColor = $typeColors[$primaryType] ?? '#A8A878';

        // función para oscurecer un color hex (porcentaje positivo -> más oscuro)
        function darkenHex($hex, $percent) {
            $hex = ltrim($hex, '#');
            if (strlen($hex) === 3) {
                $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
            }
            $r = hexdec(substr($hex,0,2));
            $g = hexdec(substr($hex,2,2));
            $b = hexdec(substr($hex,4,2));
            $r = max(0, min(255, intval($r * (1 - $percent/100))));
            $g = max(0, min(255, intval($g * (1 - $percent/100))));
            $b = max(0, min(255, intval($b * (1 - $percent/100))));
            return sprintf("#%02x%02x%02x", $r, $g, $b);
        }

        $barFill = $primaryColor;
        $barBorder = darkenHex($primaryColor, 18); // borde más oscuro
        $textOnFill = '#ffffff';
        // En colores muy claros usar texto oscuro
        $lightThresholds = ['#F8D030','#98D8D8','#EE99AC','#E0C068','#B8B8D0'];
        if (in_array(strtoupper($barFill), array_map('strtoupper', $lightThresholds))) {
            $textOnFill = '#1f2937';
        }
    @endphp

    <div class="min-h-screen {{ 'type-' . $primaryType }} p-6">

        <!-- Botón volver -->
        <a href="/" class="inline-flex items-center gap-2 text-white text-lg font-semibold mb-6">
            <span class="text-2xl">⬅</span> Regresar a la Pokédex
        </a>

        <!-- Contenedor estilo Pokédex -->
        <div class="bg-white/90 backdrop-blur-xl border-[6px] border-red-700 rounded-2xl shadow-2xl p-8">

            <!-- Nombre + ID -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-5xl font-extrabold capitalize tracking-wide">
                    {{ $pokemon['name'] }}
                </h1>

                <span class="text-3xl font-bold text-gray-700">
                    #{{ $pokemon['id'] }}
                </span>
            </div>

            <!-- Imagen -->
            <div class="flex justify-center">
                <div class="bg-gray-200 border-4 border-gray-400 rounded-xl p-4 shadow-inner">
                    <img src="{{ $pokemon['sprites']['other']['official-artwork']['front_default'] }}"
                         class="w-60 drop-shadow-xl">
                </div>
            </div>

            <!-- Tipos -->
            <div class="flex justify-center gap-4 mt-6">
                @foreach ($pokemon['types'] as $type)
                    <span class="px-4 py-2 text-white text-lg font-bold rounded-full shadow-md capitalize type-{{ $type['type']['name'] }}">
                        {{ $type['type']['name'] }}
                    </span>
                @endforeach
            </div>

            <!-- Divider -->
            <div class="my-8 h-1 bg-red-700 rounded-full"></div>

            <!-- Stats -->
            <h2 class="text-3xl font-bold mb-4 text-red-800">Estadísticas</h2>

            <div class="space-y-4">
                @foreach ($pokemon['stats'] as $stat)
                    @php
                        // Aseguramos que la barra no exceda 100% visualmente,
                        // pero dejamos el número original a la vista.
                        $value = intval($stat['base_stat']);
                        $displayWidth = $value > 150 ? 100 : $value; // cap 150 -> 100%
                        // Si quieres escalar más fino, puedes mapear por 255 o por 200, etc.
                    @endphp

                    <div>
                        <div class="flex justify-between items-baseline mb-1">
                            <p class="stat-label font-semibold text-gray-800">
                                {{ $stat['stat']['name'] }}
                            </p>
                            <p class="font-mono font-bold text-gray-700">{{ $value }}</p>
                        </div>

                        <!-- Barra de progreso tipo Pokédex (outer con borde dinámico) -->
                        <div
                            class="stat-bar-outer w-full bg-gray-200"
                            style="border: 2px solid {{ $barBorder }}; background: rgba(0,0,0,0.03); padding:4px;">
                            <div
                                class="stat-bar-inner"
                                style="width: {{ $displayWidth }}%; background: linear-gradient(90deg, {{ $barFill }}, {{ darkenHex($barFill, 8) }});">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Botón al NIVEL 3 -->
            <div class="mt-10 text-center">
                <a href="/species/{{ $species['id'] }}"
                   class="px-6 py-3"
                   style="background: linear-gradient(90deg, {{ $barFill }}, {{ darkenHex($barFill, 6) }}); color: {{ $textOnFill }}; border-radius: 12px; font-weight:700; box-shadow: 0 8px 20px rgba(0,0,0,0.15);">
                    Ver información de especie →
                </a>
            </div>

        </div>
    </div>
</body>
</html>
