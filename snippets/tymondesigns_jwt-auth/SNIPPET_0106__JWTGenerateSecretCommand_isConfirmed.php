<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0106
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Console/JWTGenerateSecretCommand.php
 * Linhas ......: 99-104
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the modification is confirmed.
 *
 * @return bool
 */
protected function isConfirmed()
{
    return $this->option('force') ? true : $this->confirm('This will invalidate all existing tokens. Are you sure you want to override the secret key?');
}
