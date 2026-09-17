<?php
/**
 * vlucas_phpdotenv:SNIPPET_0038
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ReplacingWriter.php
 * Linhas ......: 90-103
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Does the given environment variable exist.
 *
 * Returns true if it currently exists, or existed at any point in the past
 * that we are aware of.
 *
 * @param non-empty-string $name
 *
 * @return bool
 */
private function exists(string $name)
{
    if (isset($this->seen[$name])) {
        return true;
    }
    if ($this->reader->read($name)->isDefined()) {
        $this->seen[$name] = '';
        return true;
    }
    return false;
}
