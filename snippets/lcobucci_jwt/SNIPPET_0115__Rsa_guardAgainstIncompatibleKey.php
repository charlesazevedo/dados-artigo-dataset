<?php
/**
 * lcobucci_jwt:SNIPPET_0115
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Rsa.php
 * Linhas ......: 22-34
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final protected function guardAgainstIncompatibleKey(int $type, int $lengthInBits): void
{
    if ($type !== OPENSSL_KEYTYPE_RSA) {
        throw InvalidKeyProvided::incompatibleKeyType(self::KEY_TYPE_MAP[OPENSSL_KEYTYPE_RSA], self::KEY_TYPE_MAP[$type] ?? 'unknown');
    }
    if ($lengthInBits < self::MINIMUM_KEY_LENGTH) {
        throw InvalidKeyProvided::tooShort(self::MINIMUM_KEY_LENGTH, $lengthInBits);
    }
}
