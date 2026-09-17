<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0089
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 107-131
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: High Coupling (HC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Decode a JSON Web Token.
 *
 * @param  string  $token
 * @return array
 *
 * @throws \Tymon\JWTAuth\Exceptions\JWTException
 */
public function decode($token)
{
    try {
        /** @var \Lcobucci\JWT\Token\Plain */
        $token = $this->config->parser()->parse($token);
    } catch (Exception $e) {
        throw new TokenInvalidException('Could not decode token: ' . $e->getMessage(), $e->getCode(), $e);
    }
    if (!$this->config->validator()->validate($token, ...$this->config->validationConstraints())) {
        throw new TokenInvalidException('Token Signature could not be verified.');
    }
    return Collection::wrap($token->claims()->all())->map(function ($claim) {
        if ($claim instanceof DateTimeInterface) {
            return $claim->getTimestamp();
        }
        return is_object($claim) && method_exists($claim, 'getValue') ? $claim->getValue() : $claim;
    })->toArray();
}
