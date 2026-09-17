<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0049
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/Collection.php
 * Linhas ......: 72-75
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the Collection contains all of the given keys.
 *
 * @param  mixed  $claims
 * @return bool
 */
public function hasAllClaims($claims)
{
    return count($claims) && (new static($claims))->diff($this->keys())->isEmpty();
}
