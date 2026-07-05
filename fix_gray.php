<?php
$dir = __DIR__ . '/app/Views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$files = [];
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $files[] = $file->getPathname();
    }
}
$count = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    $original = $content;
    
    $content = str_replace('text-gray-300', 'text-slate-700', $content);
    $content = str_replace('text-gray-400', 'text-slate-600', $content);
    $content = str_replace('text-gray-200', 'text-slate-900', $content);
    $content = str_replace('bg-gray-900', 'bg-slate-50', $content);
    $content = str_replace('bg-gray-800', 'bg-white', $content);
    $content = str_replace('border-gray-700', 'border-slate-200', $content);
    
    if ($content !== $original) {
        file_put_contents($file, $content);
        $count++;
    }
}
echo "Done replacing gray text in $count files.\n";
