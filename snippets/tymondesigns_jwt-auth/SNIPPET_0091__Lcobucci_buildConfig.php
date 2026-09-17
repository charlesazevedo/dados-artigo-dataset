<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0091
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 166-187
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Build the configuration.
 *
 * @return \Lcobucci\JWT\Configuration
 */
protected function buildConfig(): Configuration
{
    $config = $this->isAsymmetric() ? Configuration::forAsymmetricSigner($this->signer, $this->getSigningKey(), $this->getVerificationKey()) : Configuration::forSymmetricSigner($this->signer, $this->getSigningKey());
    if (method_exists($config, 'withValidationConstraints')) {
        return $config->withValidationConstraints(new SignedWith($this->signer, $this->getVerificationKey()));
    }
    $config->setValidationConstraints(new SignedWith($this->signer, $this->getVerificationKey()));
    return $config;
}
