<?php
$file = 'resources/views/components/military/⚡personal-show.blade.php';
$content = file_get_contents($file);

$modules = [
    'ascensos' => 'emerald',
    'funciones' => 'emerald',
    'cursos' => 'emerald',
    'licencias' => 'emerald',
    'meritos' => 'emerald',
    'castigos' => 'red',
    'reintegros' => 'emerald',
    'familiares' => 'emerald',
    'direcciones' => 'emerald'
];

foreach ($modules as $rel => $color) {
    // 1. Añadir x-data al contenedor principal si no lo tiene
    // Buscamos el contenedor que está justo encima del encabezado de la tarjeta
    // Para simplificar, buscamos la estructura:
    // <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col">
    // y la reemplazamos (sólo si es seguida por el @forelse de esa relación)
    // Es más fácil usar expresiones regulares con el nombre de la variable
    
    $pattern = '/<div class="rounded-2xl border border-zinc-800 bg-zinc-900\/40 overflow-hidden flex flex-col"( x-data="\{ expanded: false \}")?>(\s*<div class="border-b.*?<\/div>\s*<div class="p-5 flex-1 overflow-y-auto.*?)(@forelse\(\$personal->'.$rel.' as )(\$index => )?(\$[a-zA-Z_]+\))/s';
    
    if (preg_match($pattern, $content, $matches)) {
        $hasXData = !empty($matches[1]);
        $headerAndDiv = $matches[2];
        
        // Reemplazar max-h-64 por :class="expanded ? 'max-h-96' : 'max-h-64'" si no existe
        if (!str_contains($headerAndDiv, ':class="expanded')) {
            $headerAndDiv = str_replace('max-h-64', ':class="expanded ? \'max-h-96\' : \'max-h-64\'"', $headerAndDiv);
        }
        
        $replacement = '<div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">' . 
                       $headerAndDiv . 
                       '@forelse($personal->'.$rel.' as $index => $matches5_var_replaced)';
        
        $replacement = str_replace('$matches5_var_replaced', $matches[5], $replacement);
        $content = preg_replace($pattern, $replacement, $content);
    }

    // 2. Añadir x-show y $index al div interno
    $pattern2 = '/(@forelse\(\$personal->'.$rel.' as \$index => \$[a-zA-Z_]+\)\s*)<div class="mb-4 last:mb-0 border-l-2 border-'.$color.'-500\/30 pl-3( transition-all)?"( x-show="expanded \|\| \{\{ \$index \}\} < 2")?>/s';
    
    if (preg_match($pattern2, $content, $matches2)) {
        $replacement2 = $matches2[1] . '<div class="mb-4 last:mb-0 border-l-2 border-'.$color.'-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">';
        $content = preg_replace($pattern2, $replacement2, $content);
    }
    
    // 3. Añadir el botón después del @endforelse
    // Buscar el @endforelse correspondiente a esta relación
    // Como no podemos saber fácilmente cuál es, lo insertamos buscando el bloque @empty ... @endforelse
    // Pero es más fácil si primero quitamos cualquier botón viejo que hayamos insertado mal.
}

// Para limpiar botones erróneos que insertamos en el paso anterior (como el de funciones en el bloque de cursos)
$content = preg_replace('/@if\(\$personal->[a-zA-Z_]+->count\(\) > 2\)\s*<button @click="expanded = !expanded".*?<\/button>\s*@endif/s', '', $content);

// Ahora insertamos los botones correctos
foreach ($modules as $rel => $color) {
    // Buscamos el @empty ... @endforelse de este bloque. 
    // Para identificar que es de esta relación, buscamos el forelse
    $pattern3 = '/(@forelse\(\$personal->'.$rel.' as.*?@endforelse)/s';
    if (preg_match($pattern3, $content, $matches3)) {
        $block = $matches3[1];
        $button = '
                @if($personal->'.$rel.'->count() > 2)
                    <button @click="expanded = !expanded" class="mt-4 w-full flex items-center justify-center gap-1 text-xs font-semibold text-'.$color.'-500 hover:text-'.$color.'-400 transition-colors pt-3 border-t border-zinc-800/50">
                        <span x-text="expanded ? \'Ver menos\' : \'Ver más (\' . ($personal->'.$rel.'->count() - 2) . \')\'"></span>
                        <svg class="h-3 w-3 transition-transform" :class="expanded ? \'rotate-180\' : \'\'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                @endif';
        $newBlock = $block . $button;
        $content = str_replace($block, $newBlock, $content);
    }
}

file_put_contents($file, $content);
echo "Archivo actualizado correctamente.\n";
