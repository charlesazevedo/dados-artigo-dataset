<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0004
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 69-81
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * {@inheritDoc}
 */
public function user()
{
    if ($this->user !== null) {
        return $this->user;
    }
    if ($this->jwt->setRequest($this->request)->getToken() && ($payload = $this->jwt->check(true)) && $this->validateSubject()) {
        return $this->user = $this->provider->retrieveById($payload['sub']);
    }
}
