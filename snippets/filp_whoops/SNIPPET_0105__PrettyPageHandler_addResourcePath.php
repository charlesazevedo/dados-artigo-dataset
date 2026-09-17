<?php
/**
 * filp_whoops:SNIPPET_0105
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 635-645
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds a path to the list of paths to be searched for resources.
 *
 * @param string $path
 *
 * @throws InvalidArgumentException If $path is not a valid directory
 *
 * @return static
 */
public function addResourcePath($path)
{
    if (!is_dir($path)) {
        throw new InvalidArgumentException("'{$path}' is not a valid directory");
    }
    array_unshift($this->searchPaths, $path);
    return $this;
}
