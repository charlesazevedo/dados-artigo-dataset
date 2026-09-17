<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0114
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Blacklist.php
 * Linhas ......: 128-139
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine whether the token has been blacklisted.
 *
 * @param  \Tymon\JWTAuth\Payload  $payload
 * @return bool
 */
public function has(Payload $payload)
{
    $val = $this->storage->get($this->getKey($payload));
    // exit early if the token was blacklisted forever,
    if ($val === 'forever') {
        return true;
    }
    // check whether the expiry + grace has past
    return !empty($val) && !Utils::isFuture($val['valid_until']);
}
