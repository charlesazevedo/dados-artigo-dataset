<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0081
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Validators/PayloadValidator.php
 * Linhas ......: 115-120
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set the refresh ttl.
 *
 * @param  int  $ttl
 * @return $this
 */
public function setRefreshTTL($ttl)
{
    $this->refreshTTL = $ttl !== null ? (int) $ttl : null;
    return $this;
}
