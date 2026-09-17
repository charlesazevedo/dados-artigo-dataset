<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0047
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/Claim.php
 * Linhas ......: 131-134
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Checks if the value matches the claim.
 *
 * @param  mixed  $value
 * @param  bool  $strict
 * @return bool
 */
public function matches($value, $strict = true)
{
    return $strict ? $this->value === $value : $this->value == $value;
}
