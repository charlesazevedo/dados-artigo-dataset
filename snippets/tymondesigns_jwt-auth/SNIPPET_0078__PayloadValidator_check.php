<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0078
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Validators/PayloadValidator.php
 * Linhas ......: 46-51
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Run the validations on the payload array.
 *
 * @param  \Tymon\JWTAuth\Claims\Collection  $value
 * @return \Tymon\JWTAuth\Claims\Collection
 */
public function check($value)
{
    $this->validateStructure($value);
    return $this->refreshFlow ? $this->validateRefresh($value) : $this->validatePayload($value);
}
