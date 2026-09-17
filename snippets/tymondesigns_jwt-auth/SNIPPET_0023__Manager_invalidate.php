<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0023
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Manager.php
 * Linhas ......: 146-156
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Invalidate a Token by adding it to the blacklist.
 *
 * @param  \Tymon\JWTAuth\Token  $token
 * @param  bool  $forceForever
 * @return bool
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
public function invalidate(Token $token, $forceForever = false)
{
    if (!$this->blacklistEnabled) {
        throw new JWTException('You must have the blacklist enabled to invalidate a token.');
    }
    return call_user_func([$this->blacklist, $forceForever ? 'addForever' : 'add'], $this->decode($token, false));
}
