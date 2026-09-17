<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0109
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Support/Utils.php
 * Linhas ......: 46-53
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Checks if a timestamp is in the past.
 *
 * @param  int  $timestamp
 * @param  int  $leeway
 * @return bool
 */
public static function isPast($timestamp, $leeway = 0)
{
    $timestamp = static::timestamp($timestamp);
    return $leeway > 0 ? $timestamp->addSeconds($leeway)->isPast() : $timestamp->isPast();
}
