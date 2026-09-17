<?php
/**
 * lcobucci_jwt:SNIPPET_0116
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/OpenSSL.php
 * Linhas ......: 27-126
 * Tipo ........: class
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract readonly class OpenSSL implements Signer
{
    protected const array KEY_TYPE_MAP = [OPENSSL_KEYTYPE_RSA => 'RSA', OPENSSL_KEYTYPE_DSA => 'DSA', OPENSSL_KEYTYPE_DH => 'DH', OPENSSL_KEYTYPE_EC => 'EC'];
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
    /** @throws CannotSignPayload */
    private function getPrivateKey(Key $key): OpenSSLAsymmetricKey
    {
        return $this->validateKey(openssl_pkey_get_private($key->contents(), $key->passphrase()));
    }
    /** @throws InvalidKeyProvided */
    final protected function verifySignature(string $expected, string $payload, Key $key): bool
    {
        $opensslKey = $this->getPublicKey($key);
        $result = openssl_verify($payload, $expected, $opensslKey, $this->algorithm());
        return $result === 1;
    }
    /** @throws InvalidKeyProvided */
    private function getPublicKey(Key $key): OpenSSLAsymmetricKey
    {
        return $this->validateKey(openssl_pkey_get_public($key->contents()));
    }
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
    private function fullOpenSSLErrorString(): string
    {
        $error = '';
        while ($msg = openssl_error_string()) {
            $error .= PHP_EOL . '* ' . $msg;
        }
        return $error;
    }
    /** @throws InvalidKeyProvided */
    abstract protected function guardAgainstIncompatibleKey(int $type, int $lengthInBits): void;
    /**
     * Returns which algorithm to be used to create/verify the signature (using OpenSSL constants)
     *
     * @internal
     */
    abstract public function algorithm(): int;
}
