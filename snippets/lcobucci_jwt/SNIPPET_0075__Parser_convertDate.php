<?php
/**
 * lcobucci_jwt:SNIPPET_0075
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Parser.php
 * Linhas ......: 152-167
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @throws InvalidTokenStructure */
private function convertDate(int|float|string $timestamp): DateTimeImmutable
{
    if (!is_numeric($timestamp)) {
        throw InvalidTokenStructure::dateIsNotParseable($timestamp);
    }
    $normalizedTimestamp = number_format((float) $timestamp, self::MICROSECOND_PRECISION, '.', '');
    $date = DateTimeImmutable::createFromFormat('U.u', $normalizedTimestamp);
    if ($date === false) {
        throw InvalidTokenStructure::dateIsNotParseable($normalizedTimestamp);
    }
    return $date;
}
