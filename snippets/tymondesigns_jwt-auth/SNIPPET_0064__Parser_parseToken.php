<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0064
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Parser/Parser.php
 * Linhas ......: 98-105
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Iterate through the parsers and attempt to retrieve
 * a value, otherwise return null.
 *
 * @return string|null
 */
public function parseToken()
{
    foreach ($this->chain as $parser) {
        if ($response = $parser->parse($this->request)) {
            return $response;
        }
    }
}
