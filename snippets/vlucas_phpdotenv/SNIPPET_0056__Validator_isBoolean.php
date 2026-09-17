<?php
/**
 * vlucas_phpdotenv:SNIPPET_0056
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Validator.php
 * Linhas ......: 100-112
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Assert that each specified variable is a boolean.
 *
 * @throws \Dotenv\Exception\ValidationException
 *
 * @return \Dotenv\Validator
 */
public function isBoolean()
{
    return $this->assertNullable(static function (string $value) {
        if ($value === '') {
            return false;
        }
        return \filter_var($value, \FILTER_VALIDATE_BOOLEAN, \FILTER_NULL_ON_FAILURE) !== null;
    }, 'is not a boolean');
}
