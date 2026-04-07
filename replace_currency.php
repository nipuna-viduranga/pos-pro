<?php

$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$iterator = new RecursiveIteratorIterator($dir);
$count = 0;

foreach ($iterator as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        $path = $file->getRealPath();
        $content = file_get_contents($path);
        
        $original = $content;

        // 1. Replace PHP/Blade formatting: ${{ number_format(...) }} -> {{ currency() }}{{ number_format(...) }}
        $content = str_replace('${{', '{{ currency() }}{{', $content);
        
        // 2. Replace hardcoded $ before integers (e.g. $0.00 usually seen in summary footers)
        $content = preg_replace('/\$([0-9]+\.[0-9]+)/', '{{ currency() }}$1', $content);
        
        // 3. Replace JS formatting in Blades: '$' + -> '{{ currency() }}' +
        $content = str_replace('\'$\' +', '\'{{ currency() }}\' +', $content);

        // 4. Special cases: discount string "-${{"
        // wait, step 1 handles it: -${{ -> -{{ currency() }}{{
        
        if ($content !== $original) {
            file_put_contents($path, $content);
            echo "Updated: $path\n";
            $count++;
        }
    }
}

echo "Done! Modifed $count files.\n";
