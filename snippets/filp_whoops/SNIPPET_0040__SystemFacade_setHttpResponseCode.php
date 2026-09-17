<?php
/**
 * filp_whoops:SNIPPET_0040
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/SystemFacade.php
 * Linhas ......: 125-135
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param int $httpCode
 *
 * @return int
 */
public function setHttpResponseCode($httpCode)
{
    if (!headers_sent()) {
        // Ensure that no 'location' header is present as otherwise this
        // will override the HTTP code being set here, and mask the
        // expected error page.
        header_remove('location');
    }
    return http_response_code($httpCode);
}
