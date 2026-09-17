<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0016
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: php-templates/translations.php
 * Linhas ......: 107-118
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function vscodeCollectTranslations(string $path, ?string $namespace = null)
{
    $realPath = realpath($path);
    if (!is_dir($realPath)) {
        return collect();
    }
    return collect(Illuminate\Support\Facades\File::allFiles($realPath))->map(fn($file) => vsCodeGetTranslationsFromFile($file, $path, $namespace))->filter();
}
