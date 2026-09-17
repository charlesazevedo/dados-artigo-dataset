<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0079
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Validators/PayloadValidator.php
 * Linhas ......: 62-67
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Ensure the payload contains the required claims and
 * the claims have the relevant type.
 *
 * @param  \Tymon\JWTAuth\Claims\Collection  $claims
 * @return void
 *
 * @throws \Tymon\JWTAuth\Exceptions\TokenInvalidException
 */
protected function validateStructure(Collection $claims)
{
    if ($this->requiredClaims && !$claims->hasAllClaims($this->requiredClaims)) {
        throw new TokenInvalidException('JWT payload does not contain the required claims');
    }
}
