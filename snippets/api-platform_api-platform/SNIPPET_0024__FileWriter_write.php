<?php
/**
 * api-platform_api-platform:SNIPPET_0024
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/FileWriter.php
 * Linhas ......: 15-20
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function write(string $path, string $contents): void
{
    if (false === @file_put_contents($path, $contents)) {
        throw new RuntimeException(sprintf('Could not write %s.', $path));
    }
}
