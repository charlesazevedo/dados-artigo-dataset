<?php
/**
 * vlucas_phpdotenv:SNIPPET_0027
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/GuardedWriter.php
 * Linhas ......: 45-54
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Write to an environment variable, if possible.
 *
 * @param non-empty-string $name
 * @param string           $value
 *
 * @return bool
 */
public function write(string $name, string $value)
{
    // Don't set non-allowed variables
    if (!$this->isAllowed($name)) {
        return false;
    }
    // Set the value on the inner writer
    return $this->writer->write($name, $value);
}
