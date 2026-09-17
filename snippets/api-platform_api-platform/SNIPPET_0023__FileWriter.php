<?php
/**
 * api-platform_api-platform:SNIPPET_0023
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/FileWriter.php
 * Linhas ......: 13-21
 * Tipo ........: class
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Throwing wrapper around file_put_contents so a failed write (permissions,
 * disk full) aborts the scaffold instead of being reported as success.
 */
final class FileWriter
{
    public static function write(string $path, string $contents): void
    {
        if (false === @file_put_contents($path, $contents)) {
            throw new RuntimeException(sprintf('Could not write %s.', $path));
        }
    }
}
