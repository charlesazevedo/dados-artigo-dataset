<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0018
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Factory.php
 * Linhas ......: 134-148
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Build the default claims.
 *
 * @return $this
 */
protected function buildClaims()
{
    // remove the exp claim if it exists and the ttl is null
    if ($this->claimFactory->getTTL() === null && $key = array_search('exp', $this->defaultClaims)) {
        unset($this->defaultClaims[$key]);
    }
    // add the default claims
    foreach ($this->defaultClaims as $claim) {
        $this->addClaim($claim, $this->claimFactory->make($claim));
    }
    // add custom claims on top, allowing them to overwrite defaults
    return $this->addClaims($this->getCustomClaims());
}
