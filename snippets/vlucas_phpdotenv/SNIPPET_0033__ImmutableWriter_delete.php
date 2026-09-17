<?php
/**
 * vlucas_phpdotenv:SNIPPET_0033
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ImmutableWriter.php
 * Linhas ......: 79-95
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Delete an environment variable, if possible.
 *
 * @param non-empty-string $name
 *
 * @return bool
 */
public function delete(string $name)
{
    // Don't clear existing environment variables
    if ($this->isExternallyDefined($name)) {
        return false;
    }
    // Clear the value on the inner writer
    if (!$this->writer->delete($name)) {
        return false;
    }
    // Leave the variable as fair game
    unset($this->loaded[$name]);
    return true;
}
