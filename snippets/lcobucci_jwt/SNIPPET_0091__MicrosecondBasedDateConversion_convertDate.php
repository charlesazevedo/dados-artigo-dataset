<?php
/**
 * lcobucci_jwt:SNIPPET_0091
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/MicrosecondBasedDateConversion.php
 * Linhas ......: 28-35
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function convertDate(DateTimeImmutable $date): int|float
{
    if ($date->format('u') === '000000') {
        return (int) $date->format('U');
    }
    return (float) $date->format('U.u');
}
