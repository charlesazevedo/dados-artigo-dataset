<?php
/**
 * lcobucci_jwt:SNIPPET_0020
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/UnsignedTokenTest.php
 * Linhas ......: 133-157
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function validUserConstraint(): Constraint
{
    return new class implements Constraint
    {
        public function assert(Token $token): void
        {
            if (!$token instanceof Token\Plain) {
                throw new ConstraintViolation();
            }
            $claims = $token->claims();
            if (!$claims->has('user')) {
                throw new ConstraintViolation();
            }
            $name = $claims->get('user')['name'] ?? '';
            $email = $claims->get('user')['email'] ?? '';
            if ($name === '' || $email === '') {
                throw new ConstraintViolation();
            }
        }
    };
}
