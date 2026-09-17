<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0025
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 140-149
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Boolean Parameter, Poor Error Reporting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check that the token is valid.
 *
 * @param  bool  $getPayload
 * @return \Tymon\JWTAuth\Payload|bool
 */
public function check($getPayload = false)
{
    try {
        $payload = $this->checkOrFail();
    } catch (JWTException $e) {
        return false;
    }
    return $getPayload ? $payload : true;
}
