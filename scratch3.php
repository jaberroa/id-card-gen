<?php
$file = 'resources/views/components/military/⚡personal-show.blade.php';
$content = file_get_contents($file);

// Fix the syntax error ))
$content = preg_replace('/@forelse\(\$personal->([a-zA-Z_]+) as \$index => \\$([a-zA-Z_]+)\)\)/', '@forelse($personal->$1 as $index => $$2)', $content);

// Ensure the last 5 sections have the x-data logic and transition classes
$modules = [
    'meritos' => 'emerald',
    'castigos' => 'red',
    'reintegros' => 'emerald',
    'familiares' => 'emerald',
    'direcciones' => 'emerald'
];

foreach ($modules as $rel => $color) {
    // 1. Añadir x-data
    $pattern = '/<div class="rounded-2xl border border-zinc-800 bg-zinc-900\/40 overflow-hidden flex flex-col">(\s*<div class="border-b.*?<\/div>\s*)<div class="p-5 flex-1 overflow-y-auto max-h-64 scrollbar-thin scrollbar-thumb-zinc-700">/s';
    if (preg_match($pattern, $content)) {
        $content = preg_replace($pattern, '<div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 overflow-hidden flex flex-col" x-data="{ expanded: false }">$1<div class="p-5 flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-zinc-700" :class="expanded ? \'max-h-96\' : \'max-h-64\'">', $content, 1);
    }
    
    // 2. Añadir transition-all y x-show al div interno
    $pattern2 = '/(@forelse\(\$personal->'.$rel.' as \$index => \$[a-zA-Z_]+\)\s*)<div class="mb-4 last:mb-0 border-l-2 border-'.$color.'-500\/30 pl-3">/s';
    if (preg_match($pattern2, $content)) {
        $content = preg_replace($pattern2, '$1<div class="mb-4 last:mb-0 border-l-2 border-'.$color.'-500/30 pl-3 transition-all" x-show="expanded || {{ $index }} < 2">', $content, 1);
    }
}

file_put_contents($file, $content);
echo "Errores corregidos.\n";
