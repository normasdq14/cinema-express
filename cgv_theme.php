<?php

$dir = __DIR__ . '/app/Views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$files = [];

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $files[] = $file->getPathname();
    }
}

$replacements = [
    // Remove Midnight Cinematic Glassmorphism and replace with CGV flat white cards
    'bg-white/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)]' => 'bg-white shadow-sm border border-slate-200',
    'bg-white/5 backdrop-blur-xl rounded-xl shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-white/10' => 'bg-white shadow-lg rounded-xl border border-slate-200',
    
    // Backgrounds
    'bg-darker' => 'bg-slate-50',
    'bg-dark' => 'bg-white',
    'bg-zinc-900' => 'bg-white',
    'bg-zinc-800' => 'bg-slate-100',
    'bg-zinc-700' => 'bg-slate-200',
    
    // Hover Backgrounds
    'hover:bg-zinc-800' => 'hover:bg-slate-50',
    'hover:bg-zinc-700' => 'hover:bg-slate-100',
    
    // Borders
    'border-zinc-800' => 'border-slate-200',
    'border-zinc-700' => 'border-slate-300',
    'focus:border-zinc-700' => 'focus:border-slate-300',
    'border-zinc-800/50' => 'border-slate-200',
    
    // Text Colors
    'text-white' => 'text-slate-900',
    'text-zinc-100' => 'text-slate-800',
    'text-zinc-200' => 'text-slate-700',
    'text-zinc-300' => 'text-slate-600',
    'text-zinc-400' => 'text-slate-500',
    'text-zinc-500' => 'text-slate-400',
    'hover:text-white' => 'hover:text-slate-900',
    'placeholder-zinc-500' => 'placeholder-slate-400',
];

$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    $original = $content;
    
    // Process complex replacements first
    foreach ($replacements as $search => $replace) {
        if (strpos($search, ' ') !== false) {
            $content = str_replace($search, $replace, $content);
        } else if (strpos($search, ':') !== false) {
            $content = str_replace($search, $replace, $content);
        } else {
            // Regex for word boundary but allowing hyphens
            $content = preg_replace('/\b' . preg_quote($search, '/') . '\b(?!\-)/', $replace, $content);
        }
    }
    
    // Remove Ambient Glow Background completely
    $ambientGlowPattern = '/<!-- Ambient Glow Background -->.*?<\/div>\s*<\/div>/is';
    $content = preg_replace($ambientGlowPattern, '<!-- Background -->
    <div class="fixed inset-0 bg-slate-50 z-0 pointer-events-none"></div>', $content);
    
    // Remove gradients on buttons
    $content = str_replace('bg-gradient-to-r from-primary to-purple-600 hover:from-primary/90 hover:to-purple-600/90 shadow-[0_0_15px_rgba(6,182,212,0.5)] hover:shadow-[0_0_25px_rgba(6,182,212,0.7)]', 'bg-primary hover:bg-red-700', $content);
    $content = str_replace('bg-gradient-to-r from-primary to-purple-600 hover:opacity-90 shadow-[0_0_15px_rgba(6,182,212,0.5)] hover:shadow-[0_0_25px_rgba(6,182,212,0.7)]', 'bg-primary hover:bg-red-700', $content);
    $content = str_replace('bg-gradient-to-r from-primary to-yellow-200', 'bg-primary', $content); // old gradient text
    
    // Navbar/Footer adjustments for CGV (White background, black text, red accents)
    if (strpos($file, 'layouts') !== false || strpos($file, 'components') !== false) {
        $content = str_replace('bg-transparent border-slate-200', 'bg-white border-b border-slate-200', $content); // Navbar
    }
    
    if ($content !== $original) {
        file_put_contents($file, $content);
        echo "Updated: " . basename($file) . "\n";
        $count++;
    }
}

echo "Total files updated: $count\n";
