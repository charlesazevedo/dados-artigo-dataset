<?php
/**
 * vlucas_phpdotenv:SNIPPET_0036
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ReplacingWriter.php
 * Linhas ......: 53-61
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
    if ($this->exists($name)) {
        return $this->writer->write($name, $value);
    }
    // succeed if nothing to do
    return true;
}
