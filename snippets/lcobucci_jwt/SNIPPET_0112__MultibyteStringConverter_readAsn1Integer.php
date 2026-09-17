<?php
/**
 * lcobucci_jwt:SNIPPET_0112
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Ecdsa/MultibyteStringConverter.php
 * Linhas ......: 126-135
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private static function readAsn1Integer(string $message, int &$position): string
{
    if (self::readAsn1Content($message, $position, self::BYTE_SIZE) !== self::ASN1_INTEGER) {
        throw ConversionFailed::integerExpected();
    }
    $length = (int) hexdec(self::readAsn1Content($message, $position, self::BYTE_SIZE));
    return self::readAsn1Content($message, $position, $length * self::BYTE_SIZE);
}
