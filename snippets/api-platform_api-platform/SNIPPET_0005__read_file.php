<?php
/**
 * api-platform_api-platform:SNIPPET_0005
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: scripts/build-phar.php
 * Linhas ......: 14-23
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function read_file(string $path): string
{
    $contents = file_get_contents($path);
    if (false === $contents) {
        fwrite(STDERR, sprintf("Could not read %s\n", $path));
        exit(1);
    }
    return $contents;
}
