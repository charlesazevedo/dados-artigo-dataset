<?php
/**
 * filp_whoops:SNIPPET_0107
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 726-732
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Null Safety, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @deprecated
 *
 * @return string
 */
public function getResourcesPath()
{
    $allPaths = $this->getResourcePaths();
    // Compat: return only the first path added
    return end($allPaths) ?: null;
}
