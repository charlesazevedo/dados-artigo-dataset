<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0005
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 90-97
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the currently authenticated user or throws an exception.
 *
 * @return \Illuminate\Contracts\Auth\Authenticatable
 *
 * @throws \Tymon\JWTAuth\Exceptions\UserNotDefinedException
 */
public function userOrFail()
{
    if (!$user = $this->user()) {
        throw new UserNotDefinedException();
    }
    return $user;
}
