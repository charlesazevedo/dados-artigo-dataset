<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0022
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Manager.php
 * Linhas ......: 120-135
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Refresh a Token and return a new Token.
 *
 * @param  \Tymon\JWTAuth\Token  $token
 * @param  bool  $forceForever
 * @param  bool  $resetClaims
 * @return \Tymon\JWTAuth\Token
 */
public function refresh(Token $token, $forceForever = false, $resetClaims = false)
{
    $this->setRefreshFlow();
    $claims = $this->buildRefreshClaims($this->decode($token));
    if ($this->blacklistEnabled) {
        // Invalidate old token
        $this->invalidate($token, $forceForever);
    }
    // Return the new token
    return $this->encode($this->payloadFactory->customClaims($claims)->make($resetClaims));
}
