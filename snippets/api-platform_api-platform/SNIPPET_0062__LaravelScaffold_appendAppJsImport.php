<?php
/**
 * api-platform_api-platform:SNIPPET_0062
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelScaffold.php
 * Linhas ......: 112-122
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Appends an ES module import to a Laravel `resources/js/app.js`. Idempotent.
 */
public static function appendAppJsImport(string $existing, string $modulePath): string
{
    $line = sprintf("import '%s';", $modulePath);
    if (str_contains($existing, $line)) {
        return $existing;
    }
    $sep = str_ends_with($existing, "\n") || '' === $existing ? '' : "\n";
    return $existing . $sep . $line . "\n";
}
