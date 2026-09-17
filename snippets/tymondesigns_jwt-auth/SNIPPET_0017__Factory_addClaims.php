<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0017
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Factory.php
 * Linhas ......: 106-113
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add an array of claims to the Payload.
 *
 * @param  array  $claims
 * @return $this
 */
protected function addClaims(array $claims)
{
    foreach ($claims as $name => $value) {
        $this->addClaim($name, $value);
    }
    return $this;
}
