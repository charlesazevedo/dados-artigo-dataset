<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0008
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 198-207
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Log a user into the application using their credentials.
 *
 * @param  array  $credentials
 * @return bool
 */
public function once(array $credentials = [])
{
    if ($this->validate($credentials)) {
        $this->setUser($this->lastAttempted);
        return true;
    }
    return false;
}
