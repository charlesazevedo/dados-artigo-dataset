<?php
/**
 * lcobucci_jwt:SNIPPET_0109
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Ecdsa/MultibyteStringConverter.php
 * Linhas ......: 44-71
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function toAsn1(string $points, int $length): string
{
    $points = bin2hex($points);
    if (self::octetLength($points) !== $length) {
        throw ConversionFailed::invalidLength();
    }
    $pointR = self::preparePositiveInteger(substr($points, 0, $length));
    $pointS = self::preparePositiveInteger(substr($points, $length, null));
    $lengthR = self::octetLength($pointR);
    $lengthS = self::octetLength($pointS);
    $totalLength = $lengthR + $lengthS + self::BYTE_SIZE + self::BYTE_SIZE;
    $lengthPrefix = $totalLength > self::ASN1_MAX_SINGLE_BYTE ? self::ASN1_LENGTH_2BYTES : '';
    $asn1 = hex2bin(self::ASN1_SEQUENCE . $lengthPrefix . dechex($totalLength) . self::ASN1_INTEGER . dechex($lengthR) . $pointR . self::ASN1_INTEGER . dechex($lengthS) . $pointS);
    assert(is_string($asn1));
    assert($asn1 !== '');
    return $asn1;
}
