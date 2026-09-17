<?php
/**
 * vlucas_phpdotenv:SNIPPET_0006
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/AdapterRepository.php
 * Linhas ......: 48-51
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the given environment variable is defined.
 *
 * @param string $name
 *
 * @return bool
 */
public function has(string $name)
{
    return '' !== $name && $this->reader->read($name)->isDefined();
}
