<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0012
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: php-templates/views.php
 * Linhas ......: 3-29
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function vsCodeFindBladeFiles($path)
{
    $paths = [];
    if (!is_dir($path)) {
        return $paths;
    }
    foreach (Symfony\Component\Finder\Finder::create()->files()->name('*.blade.php')->in($path) as $file) {
        $paths[] = ['path' => str_replace(base_path(DIRECTORY_SEPARATOR), '', $file->getRealPath()), 'isVendor' => str_contains($file->getRealPath(), base_path('vendor')), 'key' => Illuminate\Support\Str::of($file->getRealPath())->replace(realpath($path), '')->replace('.blade.php', '')->ltrim(DIRECTORY_SEPARATOR)->replace(DIRECTORY_SEPARATOR, '.')];
    }
    return $paths;
}
