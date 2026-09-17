<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0032
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 315-320
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Ensure that a token is available.
 *
 * @return void
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
protected function requireToken()
{
    if (!$this->token) {
        throw new JWTException('A token is required');
    }
}
