<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0058
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/Expiration.php
 * Linhas ......: 28-33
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
public function validatePayload()
{
    if ($this->isPast($this->getValue())) {
        throw new TokenExpiredException('Token has expired');
    }
}
