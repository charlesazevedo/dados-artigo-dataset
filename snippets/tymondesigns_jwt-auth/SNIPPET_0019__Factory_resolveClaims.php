<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0019
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Factory.php
 * Linhas ......: 155-160
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Build out the Claim DTO's.
 *
 * @return \Tymon\JWTAuth\Claims\Collection
 */
protected function resolveClaims()
{
    return $this->claims->map(function ($value, $name) {
        return $value instanceof Claim ? $value : $this->claimFactory->get($name, $value);
    });
}
