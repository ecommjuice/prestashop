<?php
/**
 * Script para limpiar la cache de PrestaShop 1.7 / 8.x
 * Colocar en la raíz de la tienda
 * Uso: ejecutar con cron -> php /ruta/tienda/clear_cache.php
 */

define('PS_ROOT_DIR', __DIR__);
$cacheDir = PS_ROOT_DIR . '/var/cache';

// Seguridad: evitar ejecución desde navegador
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

// 1. Opción recomendada: intentar usar bin/console
$console = PS_ROOT_DIR . '/bin/console';
if (file_exists($console)) {
    echo "Ejecutando cache:clear...\n";
    passthru('php ' . escapeshellarg($console) . ' cache:clear --env=prod --no-warmup', $result);
    exit($result);
}

// 2. Si no existe bin/console (fallback): borrar carpeta var/cache/*
if (is_dir($cacheDir)) {
    $it = new RecursiveDirectoryIterator($cacheDir, RecursiveDirectoryIterator::SKIP_DOTS);
    $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($files as $file) {
        $todo = ($file->isDir() ? 'rmdir' : 'unlink');
        $todo($file->getRealPath());
    }
    echo "Cache eliminada manualmente en: $cacheDir\n";
} else {
    echo "No se encontró la carpeta var/cache.\n";
}
