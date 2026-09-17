<?php
/**
 * lcobucci_jwt:SNIPPET_0039
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/LooseValidAt.php
 * Linhas ......: 22-33
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function guardLeeway(?DateInterval $leeway): DateInterval
{
    if ($leeway === null) {
        return new DateInterval('PT0S');
    }
    if ($leeway->invert === 1) {
        throw LeewayCannotBeNegative::create();
    }
    return $leeway;
}
