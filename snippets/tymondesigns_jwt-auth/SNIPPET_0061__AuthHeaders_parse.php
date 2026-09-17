<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0061
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Parser/AuthHeaders.php
 * Linhas ......: 50-67
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Try to parse the token from the request header.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return null|string
 */
public function parse(Request $request)
{
    $header = $request->headers->get($this->header) ?: $this->fromAltHeaders($request);
    if ($header !== null) {
        $position = strripos($header, $this->prefix);
        if ($position !== false) {
            $header = substr($header, $position + strlen($this->prefix));
            return trim(strpos($header, ',') !== false ? strstr($header, ',', true) : $header);
        }
    }
    return null;
}
