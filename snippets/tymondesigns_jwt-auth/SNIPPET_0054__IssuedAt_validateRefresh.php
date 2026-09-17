<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0054
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/IssuedAt.php
 * Linhas ......: 56-61
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * {@inheritdoc}
 */
public function validateRefresh($refreshTTL)
{
    if ($this->isPast($this->getValue() + $refreshTTL * 60)) {
        throw new TokenExpiredException('Token has expired and can no longer be refreshed');
    }
}
