<?php
/**
 * vlucas_phpdotenv:SNIPPET_0025
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ApacheAdapter.php
 * Linhas ......: 57-63
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Read an environment variable, if it exists.
 *
 * @param non-empty-string $name
 *
 * @return \PhpOption\Option<string>
 */
public function read(string $name)
{
    /** @var \PhpOption\Option<string> */
    return Option::fromValue(apache_getenv($name))->filter(static function ($value) {
        return \is_string($value) && $value !== '';
    });
}
