<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0097
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Provider.php
 * Linhas ......: 169-172
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the key used to sign the tokens.
 *
 * @return string|null
 */
protected function getSigningKey()
{
    return $this->isAsymmetric() ? $this->getPrivateKey() : $this->getSecret();
}
