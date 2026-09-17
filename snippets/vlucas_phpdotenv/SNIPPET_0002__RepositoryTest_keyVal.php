<?php
/**
 * vlucas_phpdotenv:SNIPPET_0002
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: tests/Dotenv/Repository/RepositoryTest.php
 * Linhas ......: 51-58
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Generates a new key/value pair or returns the previous one.
 *
 * Since most of our functionality revolves around setting/retrieving keys
 * and values, we have this utility function to help generate new, unique
 * key/value pairs.
 *
 * @param bool $reset
 *
 * @return array<string, string>
 */
private function keyVal(bool $reset = false)
{
    if (!isset($this->keyVal) || $reset) {
        $this->keyVal = [\uniqid() => \uniqid()];
    }
    return $this->keyVal;
}
