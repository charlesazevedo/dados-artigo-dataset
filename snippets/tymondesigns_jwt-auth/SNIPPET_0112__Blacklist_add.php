<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0112
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Blacklist.php
 * Linhas ......: 64-84
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add the token (jti claim) to the blacklist.
 *
 * @param  \Tymon\JWTAuth\Payload  $payload
 * @return bool
 */
public function add(Payload $payload)
{
    // if there is no exp claim then add the jwt to
    // the blacklist indefinitely
    if (!$payload->hasKey('exp')) {
        return $this->addForever($payload);
    }
    // if we have already added this token to the blacklist
    if (!empty($this->storage->get($this->getKey($payload)))) {
        return true;
    }
    $this->storage->add($this->getKey($payload), ['valid_until' => $this->getGraceTimestamp()], $this->getMinutesUntilExpired($payload));
    return true;
}
