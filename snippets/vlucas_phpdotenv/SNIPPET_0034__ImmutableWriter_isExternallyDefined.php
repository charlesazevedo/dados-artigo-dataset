<?php
/**
 * vlucas_phpdotenv:SNIPPET_0034
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ImmutableWriter.php
 * Linhas ......: 106-109
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the given variable is externally defined.
 *
 * That is, is it an "existing" variable.
 *
 * @param non-empty-string $name
 *
 * @return bool
 */
private function isExternallyDefined(string $name)
{
    return $this->reader->read($name)->isDefined() && !isset($this->loaded[$name]);
}
