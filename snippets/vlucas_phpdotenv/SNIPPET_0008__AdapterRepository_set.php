<?php
/**
 * vlucas_phpdotenv:SNIPPET_0008
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/AdapterRepository.php
 * Linhas ......: 81-88
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set an environment variable.
 *
 * @param string $name
 * @param string $value
 *
 * @throws \InvalidArgumentException
 *
 * @return bool
 */
public function set(string $name, string $value)
{
    if ('' === $name) {
        throw new InvalidArgumentException('Expected name to be a non-empty string.');
    }
    return $this->writer->write($name, $value);
}
