<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0094
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 227-242
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * {@inheritdoc}
 *
 * @return \Lcobucci\JWT\Signer\Key
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
protected function getSigningKey()
{
    if ($this->isAsymmetric()) {
        if (!$privateKey = $this->getPrivateKey()) {
            throw new JWTException('Private key is not set.');
        }
        return $this->getKey($privateKey, $this->getPassphrase() ?? '');
    }
    if (!$secret = $this->getSecret()) {
        throw new JWTException('Secret is not set.');
    }
    return $this->getKey($secret);
}
