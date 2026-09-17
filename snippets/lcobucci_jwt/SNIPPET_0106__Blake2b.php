<?php
/**
 * lcobucci_jwt:SNIPPET_0106
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Blake2b.php
 * Linhas ......: 12-36
 * Tipo ........: class
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class Blake2b implements Signer
{
    private const int MINIMUM_KEY_LENGTH_IN_BITS = 256;
    public function algorithmId(): string
    {
        return 'BLAKE2B';
    }
    public function sign(string $payload, Key $key): string
    {
        $actualKeyLength = 8 * strlen($key->contents());
        if ($actualKeyLength < self::MINIMUM_KEY_LENGTH_IN_BITS) {
            throw InvalidKeyProvided::tooShort(self::MINIMUM_KEY_LENGTH_IN_BITS, $actualKeyLength);
        }
        return sodium_crypto_generichash($payload, $key->contents());
    }
    public function verify(string $expected, string $payload, Key $key): bool
    {
        return hash_equals($expected, $this->sign($payload, $key));
    }
}
