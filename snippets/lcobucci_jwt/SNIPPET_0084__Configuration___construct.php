<?php
/**
 * lcobucci_jwt:SNIPPET_0084
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Configuration.php
 * Linhas ......: 31-51
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Excessive Parameter List (EPL), Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @param Closure(ClaimsFormatter $claimFormatter): Builder|null $builderFactory */
private function __construct(private Signer $signer, private Key $signingKey, private Key $verificationKey, private Encoder $encoder, private Decoder $decoder, ?Parser $parser, ?Validator $validator, ?Closure $builderFactory, Constraint ...$validationConstraints)
{
    $this->parser = $parser ?? new Token\Parser($decoder);
    $this->validator = $validator ?? new Validation\Validator();
    $this->builderFactory = $builderFactory ?? static function (ClaimsFormatter $claimFormatter) use ($encoder): Builder {
        return Token\Builder::new($encoder, $claimFormatter);
    };
    $this->validationConstraints = $validationConstraints;
}
