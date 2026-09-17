<?php
/**
 * lcobucci_jwt:SNIPPET_0105
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Ecdsa.php
 * Linhas ......: 36-50
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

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
