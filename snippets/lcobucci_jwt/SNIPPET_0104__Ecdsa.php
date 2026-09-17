<?php
/**
 * lcobucci_jwt:SNIPPET_0104
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Ecdsa.php
 * Linhas ......: 11-67
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract readonly class Ecdsa extends OpenSSL
{
    public function __construct(private SignatureConverter $converter = new MultibyteStringConverter())
    {
    }
    final public function sign(string $payload, Key $key): string
    {
        return $this->converter->fromAsn1($this->createSignature($key, $payload), $this->pointLength());
    }
    final public function verify(string $expected, string $payload, Key $key): bool
    {
        return $this->verifySignature($this->converter->toAsn1($expected, $this->pointLength()), $payload, $key);
    }
    /** {@inheritDoc} */
    final protected function guardAgainstIncompatibleKey(int $type, int $lengthInBits): void
    {
        if ($type !== OPENSSL_KEYTYPE_EC) {
            throw InvalidKeyProvided::incompatibleKeyType(self::KEY_TYPE_MAP[OPENSSL_KEYTYPE_EC], self::KEY_TYPE_MAP[$type] ?? 'unknown');
        }
        $expectedKeyLength = $this->expectedKeyLength();
        if ($lengthInBits !== $expectedKeyLength) {
            throw InvalidKeyProvided::incompatibleKeyLength($expectedKeyLength, $lengthInBits);
        }
    }
    /**
     * @internal
     *
     * @return positive-int
     */
    abstract public function expectedKeyLength(): int;
    /**
     * Returns the length of each point in the signature, so that we can calculate and verify R and S points properly
     *
     * @internal
     *
     * @return positive-int
     */
    abstract public function pointLength(): int;
}
