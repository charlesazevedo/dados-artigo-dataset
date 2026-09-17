<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0011
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 379-382
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the user matches the credentials.
 *
 * @param  mixed  $user
 * @param  array  $credentials
 * @return bool
 */
protected function hasValidCredentials($user, $credentials)
{
    return $user !== null && $this->provider->validateCredentials($user, $credentials);
}
