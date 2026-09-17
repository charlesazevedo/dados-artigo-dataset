<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0055
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/NotBefore.php
 * Linhas ......: 16-34
 * Tipo ........: class
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class NotBefore extends Claim
{
    use DatetimeTrait;
    /**
     * {@inheritdoc}
     */
    protected $name = 'nbf';
    /**
     * {@inheritdoc}
     */
    public function validatePayload()
    {
        if ($this->isFuture($this->getValue())) {
            throw new TokenInvalidException('Not Before (nbf) timestamp cannot be in the future');
        }
    }
}
