<?php
/**
 * vlucas_phpdotenv:SNIPPET_0058
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Validator.php
 * Linhas ......: 194-206
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Assert that the callback returns true for each variable.
 *
 * Skip checking null variable values.
 *
 * @param callable(string):bool $callback
 * @param string                $message
 *
 * @throws \Dotenv\Exception\ValidationException
 *
 * @return \Dotenv\Validator
 */
public function assertNullable(callable $callback, string $message)
{
    return $this->assert(static function (?string $value) use ($callback) {
        if ($value === null) {
            return true;
        }
        return $callback($value);
    }, $message);
}
