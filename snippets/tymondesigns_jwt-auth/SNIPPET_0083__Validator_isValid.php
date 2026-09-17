<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0083
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Validators/Validator.php
 * Linhas ......: 28-37
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Helper function to return a boolean.
 *
 * @param  array  $value
 * @return bool
 */
public function isValid($value)
{
    try {
        $this->check($value);
    } catch (JWTException $e) {
        return false;
    }
    return true;
}
