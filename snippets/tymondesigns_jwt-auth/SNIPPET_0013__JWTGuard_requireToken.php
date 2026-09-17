<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0013
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 407-414
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Ensure that a token is available in the request.
 *
 * @return \Tymon\JWTAuth\JWT
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
protected function requireToken()
{
    if (!$this->jwt->setRequest($this->getRequest())->getToken()) {
        throw new JWTException('Token could not be parsed from the request.');
    }
    return $this->jwt;
}
