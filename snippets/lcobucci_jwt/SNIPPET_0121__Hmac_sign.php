<?php
/**
 * lcobucci_jwt:SNIPPET_0121
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Hmac.php
 * Linhas ......: 14-24
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final public function sign(string $payload, Key $key): string
{
    $actualKeyLength = 8 * strlen($key->contents());
    $expectedKeyLength = $this->minimumBitsLengthForKey();
    if ($actualKeyLength < $expectedKeyLength) {
        throw InvalidKeyProvided::tooShort($expectedKeyLength, $actualKeyLength);
    }
    return hash_hmac($this->algorithm(), $payload, $key->contents(), true);
}
