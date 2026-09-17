<?php
/**
 * vlucas_phpdotenv:SNIPPET_0042
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/MultiWriter.php
 * Linhas ......: 36-45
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
    foreach ($this->writers as $writers) {
        if (!$writers->write($name, $value)) {
            return false;
        }
    }
    return true;
}
