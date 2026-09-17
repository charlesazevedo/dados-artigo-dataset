<?php
/**
 * lcobucci_jwt:SNIPPET_0011
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Validation/Constraint/ConstraintTestCase.php
 * Linhas ......: 34-41
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function issueToken(Signer $signer, Signer\Key $key, ?Closure $customization = null): UnencryptedToken
{
    return (new JwtFacade())->issue($signer, $key, $customization ?? static fn(Builder $builder) => $builder);
}
