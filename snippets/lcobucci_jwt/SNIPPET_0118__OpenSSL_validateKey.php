<?php
/**
 * lcobucci_jwt:SNIPPET_0118
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/OpenSSL.php
 * Linhas ......: 87-104
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Raises an exception when the key type is not the expected type
 *
 * @throws InvalidKeyProvided
 */
private function validateKey(OpenSSLAsymmetricKey|bool $key): OpenSSLAsymmetricKey
{
    if (is_bool($key)) {
        throw InvalidKeyProvided::cannotBeParsed($this->fullOpenSSLErrorString());
    }
    $details = openssl_pkey_get_details($key);
    assert(is_array($details));
    assert(array_key_exists('bits', $details));
    assert(is_int($details['bits']));
    assert(array_key_exists('type', $details));
    assert(is_int($details['type']));
    $this->guardAgainstIncompatibleKey($details['type'], $details['bits']);
    return $key;
}
