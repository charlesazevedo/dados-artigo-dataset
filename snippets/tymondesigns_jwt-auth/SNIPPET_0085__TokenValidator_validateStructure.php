<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0085
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Validators/TokenValidator.php
 * Linhas ......: 35-50
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  string  $token
 * @return string
 *
 * @throws \Tymon\JWTAuth\Exceptions\TokenInvalidException
 */
protected function validateStructure($token)
{
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        throw new TokenInvalidException('Wrong number of segments');
    }
    $parts = array_filter(array_map('trim', $parts));
    if (count($parts) !== 3 || implode('.', $parts) !== $token) {
        throw new TokenInvalidException('Malformed token');
    }
    return $token;
}
