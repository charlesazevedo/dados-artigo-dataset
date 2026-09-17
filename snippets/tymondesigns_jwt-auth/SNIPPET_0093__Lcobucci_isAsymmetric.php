<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0093
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 214-218
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * {@inheritdoc}
 */
protected function isAsymmetric()
{
    return is_subclass_of($this->signer, Rsa::class) || is_subclass_of($this->signer, Ecdsa::class);
}
