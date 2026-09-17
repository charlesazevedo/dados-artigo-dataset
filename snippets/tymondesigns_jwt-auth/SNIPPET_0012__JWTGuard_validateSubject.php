<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0012
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 389-398
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Ensure the JWTSubject matches what is in the token.
 *
 * @return bool
 */
protected function validateSubject()
{
    // If the provider doesn't have the necessary method
    // to get the underlying model name then allow.
    if (!method_exists($this->provider, 'getModel')) {
        return true;
    }
    return $this->jwt->checkSubjectModel($this->provider->getModel());
}
