<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0016
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Factory.php
 * Linhas ......: 79-86
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create the Payload instance.
 *
 * @param  bool  $resetClaims
 * @return \Tymon\JWTAuth\Payload
 */
public function make($resetClaims = false)
{
    if ($resetClaims) {
        $this->emptyClaims();
    }
    return $this->withClaims($this->buildClaimsCollection());
}
