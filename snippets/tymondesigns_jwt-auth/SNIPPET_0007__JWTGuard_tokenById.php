<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0007
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 185-190
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create a new token by User id.
 *
 * @param  mixed  $id
 * @return string|null
 */
public function tokenById($id)
{
    if ($user = $this->provider->retrieveById($id)) {
        return $this->jwt->fromUser($user);
    }
}
