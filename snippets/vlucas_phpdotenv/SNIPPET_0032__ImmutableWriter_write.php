<?php
/**
 * vlucas_phpdotenv:SNIPPET_0032
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ImmutableWriter.php
 * Linhas ......: 53-70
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
    // Don't overwrite existing environment variables
    // Ruby's dotenv does this with `ENV[key] ||= value`
    if ($this->isExternallyDefined($name)) {
        return false;
    }
    // Set the value on the inner writer
    if (!$this->writer->write($name, $value)) {
        return false;
    }
    // Record that we have loaded the variable
    $this->loaded[$name] = '';
    return true;
}
