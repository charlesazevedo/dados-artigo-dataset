<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0113
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Blacklist.php
 * Linhas ......: 92-107
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the number of minutes until the token expiry.
 *
 * @param  \Tymon\JWTAuth\Payload  $payload
 * @return int
 */
protected function getMinutesUntilExpired(Payload $payload)
{
    $exp = Utils::timestamp($payload['exp']);
    $iat = Utils::timestamp($payload['iat']);
    // get the latter of the two expiration dates and find
    // the number of minutes until the expiration date,
    // plus 1 minute to avoid overlap
    $expiration = $exp->max($iat->addMinutes($this->refreshTTL))->addMinute();
    $minutes = method_exists($expiration, 'diffInRealMinutes') ? $expiration->diffInRealMinutes() : $expiration->diffInUTCMinutes();
    return (int) ceil(abs($minutes));
}
