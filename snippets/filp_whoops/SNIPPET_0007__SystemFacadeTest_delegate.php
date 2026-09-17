<?php
/**
 * filp_whoops:SNIPPET_0007
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Util/SystemFacadeTest.php
 * Linhas ......: 18-23
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function delegate($fn, array $args = [])
{
    return self::$runtime ? call_user_func_array([self::$runtime, $fn], $args) : call_user_func_array("\\{$fn}", $args);
}
