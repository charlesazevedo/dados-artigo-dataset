<?php
/**
 * lcobucci_jwt:SNIPPET_0102
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Eddsa.php
 * Linhas ......: 19-26
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function sign(string $payload, Key $key): string
{
    try {
        return sodium_crypto_sign_detached($payload, $key->contents());
    } catch (SodiumException $sodiumException) {
        throw new InvalidKeyProvided($sodiumException->getMessage(), 0, $sodiumException);
    }
}
