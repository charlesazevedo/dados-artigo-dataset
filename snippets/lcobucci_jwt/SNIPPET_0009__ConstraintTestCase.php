<?php
/**
 * lcobucci_jwt:SNIPPET_0009
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Validation/Constraint/ConstraintTestCase.php
 * Linhas ......: 16-42
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract class ConstraintTestCase extends TestCase
{
    /**
     * @param array<non-empty-string, mixed> $claims
     * @param array<non-empty-string, mixed> $headers
     */
    protected function buildToken(array $claims = [], array $headers = [], ?Signature $signature = null): Plain
    {
        return new Plain(new DataSet($headers, ''), new DataSet($claims, ''), $signature ?? new Signature('sig+hash', 'sig+encoded'));
    }
    protected function issueToken(Signer $signer, Signer\Key $key, ?Closure $customization = null): UnencryptedToken
    {
        return (new JwtFacade())->issue($signer, $key, $customization ?? static fn(Builder $builder) => $builder);
    }
}
