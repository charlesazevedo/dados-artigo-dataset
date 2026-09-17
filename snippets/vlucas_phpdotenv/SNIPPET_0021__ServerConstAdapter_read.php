<?php
/**
 * vlucas_phpdotenv:SNIPPET_0021
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ServerConstAdapter.php
 * Linhas ......: 40-58
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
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
    return Option::fromArraysValue($_SERVER, $name)->filter(static function ($value) {
        return \is_scalar($value);
    })->map(static function ($value) {
        if ($value === false) {
            return 'false';
        }
        if ($value === true) {
            return 'true';
        }
        return (string) $value;
    });
}
