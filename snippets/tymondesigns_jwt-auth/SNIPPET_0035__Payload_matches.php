<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0035
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Payload.php
 * Linhas ......: 66-81
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Checks if a payload matches some expected values.
 *
 * @param  array  $values
 * @param  bool  $strict
 * @return bool
 */
public function matches(array $values, $strict = false)
{
    if (empty($values)) {
        return false;
    }
    $claims = $this->getClaims();
    foreach ($values as $key => $value) {
        if (!$claims->has($key) || !$claims->get($key)->matches($value, $strict)) {
            return false;
        }
    }
    return true;
}
