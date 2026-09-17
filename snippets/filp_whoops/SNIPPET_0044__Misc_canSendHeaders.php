<?php
/**
 * filp_whoops:SNIPPET_0044
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/Misc.php
 * Linhas ......: 21-24
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Can we at this point in time send HTTP headers?
 *
 * Currently this checks if we are even serving an HTTP request,
 * as opposed to running from a command line.
 *
 * If we are serving an HTTP request, we check if it's not too late.
 *
 * @return bool
 */
public static function canSendHeaders()
{
    return isset($_SERVER["REQUEST_URI"]) && !headers_sent();
}
