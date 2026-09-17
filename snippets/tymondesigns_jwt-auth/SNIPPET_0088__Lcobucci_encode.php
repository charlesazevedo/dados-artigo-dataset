<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0088
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 86-97
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create a JSON Web Token.
 *
 * @param  array  $payload
 * @return string
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
public function encode(array $payload)
{
    $builder = $this->getBuilderFromClaims($payload);
    try {
        return $builder->getToken($this->config->signer(), $this->config->signingKey())->toString();
    } catch (Exception $e) {
        throw new JWTException('Could not create token: ' . $e->getMessage(), $e->getCode(), $e);
    }
}
