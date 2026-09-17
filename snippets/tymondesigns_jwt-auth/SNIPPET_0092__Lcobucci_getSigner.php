<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0092
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 196-209
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the signer instance.
 *
 * @return \Lcobucci\JWT\Signer
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
protected function getSigner()
{
    if (!array_key_exists($this->algo, $this->signers)) {
        throw new JWTException('The given algorithm could not be found');
    }
    $signer = $this->signers[$this->algo];
    if (is_subclass_of($signer, Ecdsa::class) && $this->usingV4()) {
        return $signer::create();
    }
    return new $signer();
}
