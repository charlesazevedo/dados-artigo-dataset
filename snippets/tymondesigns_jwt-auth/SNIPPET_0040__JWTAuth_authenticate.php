<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0040
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTAuth.php
 * Linhas ......: 61-70
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Authenticate a user via a token.
 *
 * @return \Tymon\JWTAuth\Contracts\JWTSubject|false
 */
public function authenticate()
{
    $id = $this->getPayload()->get('sub');
    if (!$this->auth->byId($id)) {
        return false;
    }
    return $this->user();
}
