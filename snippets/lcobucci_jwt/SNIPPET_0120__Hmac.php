<?php
/**
 * lcobucci_jwt:SNIPPET_0120
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Hmac.php
 * Linhas ......: 12-44
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract readonly class Hmac implements Signer
{
    final public function sign(string $payload, Key $key): string
    {
        $actualKeyLength = 8 * strlen($key->contents());
        $expectedKeyLength = $this->minimumBitsLengthForKey();
        if ($actualKeyLength < $expectedKeyLength) {
            throw InvalidKeyProvided::tooShort($expectedKeyLength, $actualKeyLength);
        }
        return hash_hmac($this->algorithm(), $payload, $key->contents(), true);
    }
    final public function verify(string $expected, string $payload, Key $key): bool
    {
        return hash_equals($expected, $this->sign($payload, $key));
    }
    /**
     * @internal
     *
     * @return non-empty-string
     */
    abstract public function algorithm(): string;
    /**
     * @internal
     *
     * @return positive-int
     */
    abstract public function minimumBitsLengthForKey(): int;
}
