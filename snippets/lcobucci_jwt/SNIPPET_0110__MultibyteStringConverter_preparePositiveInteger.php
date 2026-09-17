<?php
/**
 * lcobucci_jwt:SNIPPET_0110
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Ecdsa/MultibyteStringConverter.php
 * Linhas ......: 78-92
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private static function preparePositiveInteger(string $data): string
{
    if (substr($data, 0, self::BYTE_SIZE) > self::ASN1_BIG_INTEGER_LIMIT) {
        return self::ASN1_NEGATIVE_INTEGER . $data;
    }
    while (substr($data, 0, self::BYTE_SIZE) === self::ASN1_NEGATIVE_INTEGER && substr($data, 2, self::BYTE_SIZE) <= self::ASN1_BIG_INTEGER_LIMIT) {
        $data = substr($data, 2, null);
    }
    return $data;
}
