<?php
/**
 * lcobucci_jwt:SNIPPET_0117
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/OpenSSL.php
 * Linhas ......: 42-55
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return non-empty-string
 *
 * @throws CannotSignPayload
 * @throws InvalidKeyProvided
 */
final protected function createSignature(Key $key, string $payload): string
{
    $opensslKey = $this->getPrivateKey($key);
    $signature = '';
    if (!openssl_sign($payload, $signature, $opensslKey, $this->algorithm())) {
        throw CannotSignPayload::errorHappened($this->fullOpenSSLErrorString());
    }
    return $signature;
}
