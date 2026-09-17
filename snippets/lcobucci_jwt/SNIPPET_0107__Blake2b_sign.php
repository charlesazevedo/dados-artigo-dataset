<?php
/**
 * lcobucci_jwt:SNIPPET_0107
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Blake2b.php
 * Linhas ......: 21-30
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function sign(string $payload, Key $key): string
{
    $actualKeyLength = 8 * strlen($key->contents());
    if ($actualKeyLength < self::MINIMUM_KEY_LENGTH_IN_BITS) {
        throw InvalidKeyProvided::tooShort(self::MINIMUM_KEY_LENGTH_IN_BITS, $actualKeyLength);
    }
    return sodium_crypto_generichash($payload, $key->contents());
}
