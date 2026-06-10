<?php
/**
 * Manual downloader and installer for barryvdh/laravel-dompdf
 * to bypass composer hanging issues.
 */

$packages = [
    'barryvdh/laravel-dompdf' => 'https://github.com/barryvdh/laravel-dompdf/archive/refs/tags/v3.0.1.zip',
    'dompdf/dompdf' => 'https://github.com/dompdf/dompdf/archive/refs/tags/v3.0.0.zip',
    'phenx/php-font-lib' => 'https://github.com/PhenX/php-font-lib/archive/refs/tags/0.5.6.zip',
    'phenx/php-svg-lib' => 'https://github.com/PhenX/php-svg-lib/archive/refs/tags/0.5.3.zip',
    'masterminds/html5' => 'https://github.com/Masterminds/html5-php/archive/refs/tags/2.9.0.zip',
    'sabberworm/php-css-parser' => 'https://github.com/sabberworm/PHP-CSS-Parser/archive/refs/tags/8.5.1.zip'
];

$vendorDir = __DIR__ . '/vendor';

echo "Running manual package installation...\n";

foreach ($packages as $name => $url) {
    echo "Downloading $name...\n";
    $zipFile = __DIR__ . '/' . str_replace('/', '_', $name) . '.zip';
    
    // Download
    $ch = curl_init($url);
    $fp = fopen($zipFile, 'w');
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_exec($ch);
    curl_close($ch);
    fclose($fp);
    
    // Extract
    $zip = new ZipArchive;
    if ($zip->open($zipFile) === TRUE) {
        $extractPath = $vendorDir . '/' . $name;
        if (!is_dir(dirname($extractPath))) {
            mkdir(dirname($extractPath), 0777, true);
        }
        
        // Extract to temporary dir first
        $tempExtract = __DIR__ . '/temp_extract_' . time();
        $zip->extractTo($tempExtract);
        $zip->close();
        
        // Find the extracted folder (GitHub adds a hash suffix)
        $extractedFolders = glob($tempExtract . '/*', GLOB_ONLYDIR);
        if (!empty($extractedFolders)) {
            $sourceDir = $extractedFolders[0];
            
            // Move to final destination
            if (is_dir($extractPath)) {
                // Remove old if exists
                function rrmdir($dir) { 
                    if (is_dir($dir)) { 
                        $objects = scandir($dir);
                        foreach ($objects as $object) { 
                            if ($object != "." && $object != "..") { 
                                if (is_dir($dir. DIRECTORY_SEPARATOR .$object) && !is_link($dir."/".$object))
                                    rrmdir($dir. DIRECTORY_SEPARATOR .$object);
                                else
                                    unlink($dir. DIRECTORY_SEPARATOR .$object); 
                            } 
                        }
                        rmdir($dir); 
                    } 
                }
                rrmdir($extractPath);
            }
            
            rename($sourceDir, $extractPath);
            echo "Successfully extracted $name to vendor/$name\n";
        }
        
        // Cleanup temp
        rrmdir($tempExtract);
        unlink($zipFile);
    } else {
        echo "Failed to extract $name\n";
    }
}

// Update composer.json
$composerJsonPath = __DIR__ . '/composer.json';
$composerJson = json_decode(file_get_contents($composerJsonPath), true);
if (!isset($composerJson['require']['barryvdh/laravel-dompdf'])) {
    $composerJson['require']['barryvdh/laravel-dompdf'] = '^3.0.1';
    file_put_contents($composerJsonPath, json_encode($composerJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo "Updated composer.json\n";
}

echo "\nInstallation complete. Please run: php artisan package:discover\n";
