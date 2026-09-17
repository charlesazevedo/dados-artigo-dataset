<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0006
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 117-126
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Attempt to authenticate the user using the given credentials and return the token.
 *
 * @param  array  $credentials
 * @param  bool  $login
 * @return bool|string
 */
public function attempt(array $credentials = [], $login = true)
{
    $this->lastAttempted = $user = $this->provider->retrieveByCredentials($credentials);
    if ($this->hasValidCredentials($user, $credentials)) {
        return $login ? $this->login($user) : true;
    }
    return false;
}
