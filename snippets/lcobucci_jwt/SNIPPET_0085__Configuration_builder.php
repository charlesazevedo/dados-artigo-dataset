<?php
/**
 * lcobucci_jwt:SNIPPET_0085
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Configuration.php
 * Linhas ......: 109-112
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function builder(?ClaimsFormatter $claimFormatter = null): Builder
{
    return ($this->builderFactory)($claimFormatter ?? ChainedFormatter::default());
}
