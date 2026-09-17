<?php
/**
 * lcobucci_jwt:SNIPPET_0013
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Benchmark/AlgorithmsBench.php
 * Linhas ......: 101-117
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function resolveAlgorithm(string $name): Signer
{
    return match ($name) {
        'HS256' => new Signer\Hmac\Sha256(),
        'HS384' => new Signer\Hmac\Sha384(),
        'HS512' => new Signer\Hmac\Sha512(),
        'RS256' => new Signer\Rsa\Sha256(),
        'RS384' => new Signer\Rsa\Sha384(),
        'RS512' => new Signer\Rsa\Sha512(),
        'ES256' => new Signer\Ecdsa\Sha256(),
        'ES384' => new Signer\Ecdsa\Sha384(),
        'ES512' => new Signer\Ecdsa\Sha512(),
        'EdDSA' => new Signer\Eddsa(),
        'BLAKE2B' => new Signer\Blake2b(),
        default => throw new RuntimeException('Unknown algorithm'),
    };
}
