<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0080
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Validators/PayloadValidator.php
 * Linhas ......: 91-94
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check the token in the refresh flow context.
 *
 * @param  \Tymon\JWTAuth\Claims\Collection  $claims
 * @return \Tymon\JWTAuth\Claims\Collection
 *
 * @throws \Tymon\JWTAuth\Exceptions\TokenExpiredException
 */
protected function validateRefresh(Collection $claims)
{
    return $this->refreshTTL === null ? $claims : $claims->validate('refresh', $this->refreshTTL);
}
