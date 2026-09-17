<?php
/**
 * vlucas_phpdotenv:SNIPPET_0007
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/AdapterRepository.php
 * Linhas ......: 62-69
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get an environment variable.
 *
 * @param string $name
 *
 * @throws \InvalidArgumentException
 *
 * @return string|null
 */
public function get(string $name)
{
    if ('' === $name) {
        throw new InvalidArgumentException('Expected name to be a non-empty string.');
    }
    return $this->reader->read($name)->getOrElse(null);
}
