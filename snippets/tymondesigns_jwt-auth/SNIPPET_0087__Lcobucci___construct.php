<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0087
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 53-59
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create the Lcobucci provider.
 *
 * @param  string  $secret
 * @param  string  $algo
 * @param  array  $keys
 * @param  \Lcobucci\JWT\Configuration|null  $config
 * @return void
 */
public function __construct($secret, $algo, array $keys, $config = null)
{
    parent::__construct($secret, $algo, $keys);
    $this->signer = $this->getSigner();
    $this->config = $config ?: $this->buildConfig();
}
