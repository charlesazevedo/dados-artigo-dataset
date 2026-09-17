<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0068
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Parser/Cookies.php
 * Linhas ......: 40-47
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Try to parse the token from the request cookies.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return null|string
 */
public function parse(Request $request)
{
    if ($this->decrypt && $request->hasCookie($this->key)) {
        return Crypt::decrypt($request->cookie($this->key));
    }
    return $request->cookie($this->key);
}
