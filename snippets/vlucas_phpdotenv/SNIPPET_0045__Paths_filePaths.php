<?php
/**
 * vlucas_phpdotenv:SNIPPET_0045
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Store/File/Paths.php
 * Linhas ......: 32-43
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the full paths to the files.
 *
 * @param string[] $paths
 * @param string[] $names
 *
 * @return string[]
 */
public static function filePaths(array $paths, array $names)
{
    $files = [];
    foreach ($paths as $path) {
        foreach ($names as $name) {
            $files[] = \rtrim($path, \DIRECTORY_SEPARATOR) . \DIRECTORY_SEPARATOR . $name;
        }
    }
    return $files;
}
