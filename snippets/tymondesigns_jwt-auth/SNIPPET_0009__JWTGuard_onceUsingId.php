<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0009
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 215-224
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Log the given User into the application.
 *
 * @param  mixed  $id
 * @return bool
 */
public function onceUsingId($id)
{
    if ($user = $this->provider->retrieveById($id)) {
        $this->setUser($user);
        return true;
    }
    return false;
}
