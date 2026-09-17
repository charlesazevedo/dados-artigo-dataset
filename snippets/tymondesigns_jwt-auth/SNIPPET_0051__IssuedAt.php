<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0051
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/IssuedAt.php
 * Linhas ......: 18-62
 * Tipo ........: class
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class IssuedAt extends Claim
{
    use DatetimeTrait {
        validateCreate as commonValidateCreate;
    }
    /**
     * {@inheritdoc}
     */
    protected $name = 'iat';
    /**
     * {@inheritdoc}
     */
    public function validateCreate($value)
    {
        $this->commonValidateCreate($value);
        if ($this->isFuture($value)) {
            throw new InvalidClaimException($this);
        }
        return $value;
    }
    /**
     * {@inheritdoc}
     */
    public function validatePayload()
    {
        if ($this->isFuture($this->getValue())) {
            throw new TokenInvalidException('Issued At (iat) timestamp cannot be in the future');
        }
    }
    /**
     * {@inheritdoc}
     */
    public function validateRefresh($refreshTTL)
    {
        if ($this->isPast($this->getValue() + $refreshTTL * 60)) {
            throw new TokenExpiredException('Token has expired and can no longer be refreshed');
        }
    }
}
