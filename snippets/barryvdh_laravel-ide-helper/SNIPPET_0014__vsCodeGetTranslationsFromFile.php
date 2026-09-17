<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0014
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: php-templates/translations.php
 * Linhas ......: 3-71
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function vsCodeGetTranslationsFromFile(Symfony\Component\Finder\SplFileInfo $file, $path, $namespace)
{
    if ($file->getExtension() !== 'php') {
        return null;
    }
    $filePath = $file->getRealPath();
    $relativePath = trim(str_replace($path, '', $file->getPath()), DIRECTORY_SEPARATOR);
    $lang = explode(DIRECTORY_SEPARATOR, $relativePath)[0] ?? null;
    if (!$lang) {
        return null;
    }
    $keyPath = str_replace($path . DIRECTORY_SEPARATOR . $lang . DIRECTORY_SEPARATOR, '', $filePath);
    $keyWithSlashes = str_replace('.php', '', $keyPath);
    $baseKey = str_replace(DIRECTORY_SEPARATOR, '.', $keyWithSlashes);
    if ($namespace) {
        $baseKey = "{$namespace}::{$baseKey}";
    }
    try {
        $translations = require $filePath;
    } catch (Throwable $e) {
        return null;
    }
    if (!is_array($translations)) {
        return null;
    }
    $fileLines = Illuminate\Support\Facades\File::lines($filePath);
    $lines = [];
    $inComment = false;
    foreach ($fileLines as $index => $line) {
        $trimmed = trim($line);
        if (str_starts_with($trimmed, '/*')) {
            $inComment = true;
        }
        if ($inComment) {
            if (str_ends_with($trimmed, '*/')) {
                $inComment = false;
            }
            continue;
        }
        if (str_starts_with($trimmed, '//')) {
            continue;
        }
        $lines[] = [$index + 1, $trimmed];
    }
    return ['k' => $baseKey, 'la' => $lang, 'vs' => collect(Illuminate\Support\Arr::dot($translations))->map(fn($value, $dotKey) => vsCodeTranslationValue($dotKey, $value, str_replace(base_path(DIRECTORY_SEPARATOR), '', $filePath), $lines))->filter()];
}
