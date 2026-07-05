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
    // Cards & Glassmorphism
    'bg-white shadow-sm border border-slate-200' => 'bg-white/5 backdrop-blur-xl border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.5)]',
    'bg-white/80 backdrop-blur-md rounded-xl shadow-2xl border border-slate-300/50' => 'bg-white/5 backdrop-blur-xl rounded-xl shadow-[0_8px_32px_rgba(0,0,0,0.5)] border border-white/10',
    
    // Backgrounds
    'bg-slate-50' => 'bg-darker',
    'bg-slate-100' => 'bg-dark',
    'bg-white' => 'bg-zinc-900', // fallback for remaining white backgrounds
    'bg-slate-200' => 'bg-zinc-800',
    'bg-slate-300' => 'bg-zinc-700',
    
    // Hover Backgrounds
    'hover:bg-slate-50' => 'hover:bg-zinc-800',
    'hover:bg-slate-100' => 'hover:bg-zinc-800',
    'hover:bg-slate-200' => 'hover:bg-zinc-700',
    
    // Borders
    'border-slate-200' => 'border-zinc-800',
    'border-slate-300' => 'border-zinc-700',
    'focus:border-slate-300' => 'focus:border-zinc-700',
    
    // Text Colors
    'text-slate-900' => 'text-white',
    'text-slate-800' => 'text-zinc-100',
    'text-slate-700' => 'text-zinc-200',
    'text-slate-600' => 'text-zinc-300',
    'text-slate-500' => 'text-zinc-400',
    'text-slate-400' => 'text-zinc-500',
    'hover:text-slate-900' => 'hover:text-white',
    'placeholder-slate-400' => 'placeholder-zinc-500',
];

$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    $original = $content;
    
    // Process complex replacements first (like bg-card equivalent)
    // Then simple word replacements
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
    
    // Layout specifics for Midnight Cinematic ambient glow
    if (strpos($file, 'layouts') !== false) {
        // Change ambient background glow in layouts
        $lightBgPattern = '/<div class="fixed inset-0 bg-darker z-0 pointer-events-none"><\/div>/is';
        $ambientGlow = '<!-- Ambient Glow Background -->
    <div class="fixed inset-0 bg-darker z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-[20%] -right-[10%] w-[70%] h-[70%] rounded-full bg-primary/20 blur-[120px] mix-blend-screen"></div>
        <div class="absolute -bottom-[20%] -left-[10%] w-[60%] h-[60%] rounded-full bg-purple-600/20 blur-[120px] mix-blend-screen"></div>
    </div>';
        $content = preg_replace($lightBgPattern, $ambientGlow, $content);
        
        $lightBgPattern2 = '/<div class="fixed inset-0 bg-dark z-0 pointer-events-none"><\/div>/is';
        $content = preg_replace($lightBgPattern2, $ambientGlow, $content);
    }
    
    // Auth specific background update
    if (strpos($file, 'auth\\') !== false || strpos($file, 'auth/') !== false) {
        $content = str_replace('<div class="fixed inset-0 bg-dark z-0 pointer-events-none"></div>', '<!-- Ambient Glow Background -->
    <div class="fixed inset-0 bg-darker z-0 pointer-events-none"></div>
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-[20%] -right-[10%] w-[70%] h-[70%] rounded-full bg-primary/30 blur-[120px] mix-blend-screen"></div>
        <div class="absolute -bottom-[20%] -left-[10%] w-[60%] h-[60%] rounded-full bg-purple-600/30 blur-[120px] mix-blend-screen"></div>
    </div>', $content);
    }
    
    // Button gradients
    $content = str_replace('bg-primary hover:bg-primary-dark', 'bg-gradient-to-r from-primary to-purple-600 hover:from-primary/90 hover:to-purple-600/90 shadow-[0_0_15px_rgba(6,182,212,0.5)] hover:shadow-[0_0_25px_rgba(6,182,212,0.7)]', $content);
    $content = str_replace('bg-primary hover:opacity-90', 'bg-gradient-to-r from-primary to-purple-600 hover:opacity-90 shadow-[0_0_15px_rgba(6,182,212,0.5)] hover:shadow-[0_0_25px_rgba(6,182,212,0.7)]', $content);
    
    if ($content !== $original) {
        file_put_contents($file, $content);
        echo "Updated: " . basename($file) . "\n";
        $count++;
    }
}

echo "Total files updated: $count\n";
