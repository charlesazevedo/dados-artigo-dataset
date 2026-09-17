<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0026
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 156-167
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the token.
 *
 * @return \Tymon\JWTAuth\Token|null
 */
public function getToken()
{
    if ($this->token === null) {
        try {
            $this->parseToken();
        } catch (JWTException $e) {
            $this->token = null;
        }
    }
    return $this->token;
}
