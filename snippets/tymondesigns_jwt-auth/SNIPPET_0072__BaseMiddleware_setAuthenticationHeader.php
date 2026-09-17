<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0072
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Middleware/BaseMiddleware.php
 * Linhas ......: 83-89
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set the authentication header.
 *
 * @param  \Illuminate\Http\Response|\Illuminate\Http\JsonResponse  $response
 * @param  string|null  $token
 * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
 */
protected function setAuthenticationHeader($response, $token = null)
{
    $token = $token ?: $this->auth->refresh();
    $response->headers->set('Authorization', 'Bearer ' . $token);
    return $response;
}
