<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0060
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Parser/AuthHeaders.php
 * Linhas ......: 39-42
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Attempt to parse the token from some other possible headers.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return null|string
 */
protected function fromAltHeaders(Request $request)
{
    return $request->server->get('HTTP_AUTHORIZATION') ?: $request->server->get('REDIRECT_HTTP_AUTHORIZATION');
}
