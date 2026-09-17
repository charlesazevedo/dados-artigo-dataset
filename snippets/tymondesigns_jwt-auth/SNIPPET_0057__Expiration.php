<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0057
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/Expiration.php
 * Linhas ......: 16-34
 * Tipo ........: class
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class Expiration extends Claim
{
    use DatetimeTrait;
    /**
     * {@inheritdoc}
     */
    protected $name = 'exp';
    /**
     * {@inheritdoc}
     */
    public function validatePayload()
    {
        if ($this->isPast($this->getValue())) {
            throw new TokenExpiredException('Token has expired');
        }
    }
}
