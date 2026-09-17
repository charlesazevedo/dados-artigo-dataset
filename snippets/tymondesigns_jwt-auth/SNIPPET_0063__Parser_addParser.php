<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0063
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Parser/Parser.php
 * Linhas ......: 61-66
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add a new parser to the chain.
 *
 * @param  array|\Tymon\JWTAuth\Contracts\Http\Parser  $parsers
 * @return $this
 */
public function addParser($parsers)
{
    $this->chain = array_merge($this->chain, is_array($parsers) ? $parsers : [$parsers]);
    return $this;
}
