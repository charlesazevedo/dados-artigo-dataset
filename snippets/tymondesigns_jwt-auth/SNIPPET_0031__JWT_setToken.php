<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0031
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 289-294
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set the token.
 *
 * @param  \Tymon\JWTAuth\Token|string  $token
 * @return $this
 */
public function setToken($token)
{
    $this->token = $token instanceof Token ? $token : new Token($token);
    return $this;
}
