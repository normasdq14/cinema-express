<?php
/**
 * Netflix/Letterboxd Dark Theme Converter
 * Converts CGV Light (slate) classes to Netflix Dark classes
 */

$dir = __DIR__ . '/app/Views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$files = [];

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $files[] = $file->getPathname();
    }
}

$replacements = [
    // === BACKGROUNDS ===
    'bg-slate-50'  => 'bg-dark',
    'bg-slate-100' => 'bg-card',
    'bg-slate-200' => 'bg-zinc-700',
    'bg-white'     => 'bg-card',
    
    // Hover backgrounds
    'hover:bg-slate-50'  => 'hover:bg-zinc-800',
    'hover:bg-slate-100' => 'hover:bg-zinc-700',
    'hover:bg-slate-200' => 'hover:bg-zinc-600',
    'hover:bg-white'     => 'hover:bg-zinc-800',

    // === BORDERS ===
    'border-slate-100' => 'border-zinc-800',
    'border-slate-200' => 'border-zinc-800',
    'border-slate-300' => 'border-zinc-700',
    'border-slate-400' => 'border-zinc-600',
    'ring-black'       => 'ring-white',

    // === TEXT COLORS ===
    'text-slate-900' => 'text-white',
    'text-slate-800' => 'text-zinc-100',
    'text-slate-700' => 'text-zinc-300',
    'text-slate-600' => 'text-zinc-400',
    'text-slate-500' => 'text-zinc-500',
    'text-slate-400' => 'text-zinc-600',
    'text-slate-300' => 'text-zinc-400',
    'hover:text-slate-900' => 'hover:text-white',
    'hover:text-slate-700' => 'hover:text-white',
    'placeholder-slate-400' => 'placeholder-zinc-500',
    'placeholder-slate-500' => 'placeholder-zinc-600',

    // === FOCUS ===
    'focus:border-slate-300' => 'focus:border-zinc-600',
    'focus:ring-slate-500'   => 'focus:ring-zinc-500',

    // === INPUT BACKGROUNDS ===
    'bg-white border border-slate-200 text-slate-900 placeholder-slate-400'
        => 'bg-zinc-800 border border-zinc-700 text-white placeholder-zinc-500',
];

$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    $original = $content;

    // Apply replacements - multi-word first, then single
    foreach ($replacements as $search => $replace) {
        if (strpos($search, ' ') !== false) {
            $content = str_replace($search, $replace, $content);
        } elseif (strpos($search, ':') !== false) {
            $content = str_replace($search, $replace, $content);
        } else {
            $content = preg_replace('/\b' . preg_quote($search, '/') . '\b(?![-\w])/', $replace, $content);
        }
    }

    if ($content !== $original) {
        file_put_contents($file, $content);
        echo "Updated: " . basename($file) . "\n";
        $count++;
    }
}
echo "\nTotal files updated: $count\n";
