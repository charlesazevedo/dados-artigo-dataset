<?php
/**
 * lcobucci_jwt:SNIPPET_0048
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/SignedWithUntilDate.php
 * Linhas ......: 19-33
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Unnecessary Object Allocation
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __construct(Signer $signer, Signer\Key $key, private DateTimeImmutable $validUntil, ?ClockInterface $clock = null)
{
    $this->verifySignature = new SignedWith($signer, $key);
    $this->clock = $clock ?? new class implements ClockInterface
    {
        public function now(): DateTimeImmutable
        {
            return new DateTimeImmutable();
        }
    };
}
