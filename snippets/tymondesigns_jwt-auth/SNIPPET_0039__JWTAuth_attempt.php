<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0039
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTAuth.php
 * Linhas ......: 47-54
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Attempt to authenticate the user and return the token.
 *
 * @param  array  $credentials
 * @return false|string
 */
public function attempt(array $credentials)
{
    if (!$this->auth->byCredentials($credentials)) {
        return false;
    }
    return $this->fromUser($this->user());
}
