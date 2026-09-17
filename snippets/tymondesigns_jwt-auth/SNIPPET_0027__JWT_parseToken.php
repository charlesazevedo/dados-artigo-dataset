<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0027
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 176-183
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Parse the token from the request.
 *
 * @return $this
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
public function parseToken()
{
    if (!$token = $this->parser->parseToken()) {
        throw new JWTException('The token could not be parsed from the request');
    }
    return $this->setToken($token);
}
