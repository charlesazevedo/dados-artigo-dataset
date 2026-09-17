<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0090
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/JWT/Lcobucci.php
 * Linhas ......: 139-159
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create an instance of the builder with all of the claims applied.
 *
 * @param  array  $payload
 * @return \Lcobucci\JWT\Token\Builder
 */
protected function getBuilderFromClaims(array $payload): Builder
{
    return array_reduce(array_keys($payload), function (Builder $builder, string $key) use ($payload): Builder {
        $value = $payload[$key];
        return match ($key) {
            RegisteredClaims::ID => $builder->identifiedBy($value),
            RegisteredClaims::EXPIRATION_TIME => $builder->expiresAt(DateTimeImmutable::createFromFormat('U', $value)),
            RegisteredClaims::NOT_BEFORE => $builder->canOnlyBeUsedAfter(DateTimeImmutable::createFromFormat('U', $value)),
            RegisteredClaims::ISSUED_AT => $builder->issuedAt(DateTimeImmutable::createFromFormat('U', $value)),
            RegisteredClaims::ISSUER => $builder->issuedBy($value),
            RegisteredClaims::AUDIENCE => $builder->permittedFor($value),
            RegisteredClaims::SUBJECT => $builder->relatedTo($value),
            default => $builder->withClaim($key, $value),
        };
    }, $this->config->builder());
}
