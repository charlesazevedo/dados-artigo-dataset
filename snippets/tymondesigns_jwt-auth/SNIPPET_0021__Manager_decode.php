<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0021
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Manager.php
 * Linhas ......: 96-110
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Decode a Token and return the Payload.
 *
 * @param  \Tymon\JWTAuth\Token  $token
 * @param  bool  $checkBlacklist
 * @return \Tymon\JWTAuth\Payload
 *
 * @throws \Tymon\JWTAuth\Exceptions\TokenBlacklistedException
 */
public function decode(Token $token, $checkBlacklist = true)
{
    $payloadArray = $this->provider->decode($token->get());
    $payload = $this->payloadFactory->setRefreshFlow($this->refreshFlow)->customClaims($payloadArray)->make();
    if ($checkBlacklist && $this->blacklistEnabled && $this->blacklist->has($payload)) {
        throw new TokenBlacklistedException('The token has been blacklisted');
    }
    return $payload;
}
