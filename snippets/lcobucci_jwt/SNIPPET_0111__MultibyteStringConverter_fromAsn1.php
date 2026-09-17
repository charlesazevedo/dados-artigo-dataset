<?php
/**
 * lcobucci_jwt:SNIPPET_0111
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Ecdsa/MultibyteStringConverter.php
 * Linhas ......: 94-116
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function fromAsn1(string $signature, int $length): string
{
    $message = bin2hex($signature);
    $position = 0;
    if (self::readAsn1Content($message, $position, self::BYTE_SIZE) !== self::ASN1_SEQUENCE) {
        throw ConversionFailed::incorrectStartSequence();
    }
    // @phpstan-ignore-next-line
    if (self::readAsn1Content($message, $position, self::BYTE_SIZE) === self::ASN1_LENGTH_2BYTES) {
        $position += self::BYTE_SIZE;
    }
    $pointR = self::retrievePositiveInteger(self::readAsn1Integer($message, $position));
    $pointS = self::retrievePositiveInteger(self::readAsn1Integer($message, $position));
    $points = hex2bin(str_pad($pointR, $length, '0', STR_PAD_LEFT) . str_pad($pointS, $length, '0', STR_PAD_LEFT));
    assert(is_string($points));
    assert($points !== '');
    return $points;
}
