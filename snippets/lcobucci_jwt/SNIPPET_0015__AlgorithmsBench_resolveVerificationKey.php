<?php
/**
 * lcobucci_jwt:SNIPPET_0015
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Benchmark/AlgorithmsBench.php
 * Linhas ......: 139-150
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function resolveVerificationKey(string $name): Key
{
    return match ($name) {
        'HS256', 'HS384', 'HS512', 'BLAKE2B' => $this->resolveSigningKey($name),
        'RS256', 'RS384', 'RS512' => InMemory::file(__DIR__ . '/Rsa/public.key'),
        'ES256' => InMemory::file(__DIR__ . '/Ecdsa/public-256.key'),
        'ES384' => InMemory::file(__DIR__ . '/Ecdsa/public-384.key'),
        'ES512' => InMemory::file(__DIR__ . '/Ecdsa/public-521.key'),
        'EdDSA' => InMemory::base64Encoded('R0TLf2hkQaCg/z7eR/4mIBgpWu0NOAnYzlKS0q42YbY='),
        default => throw new RuntimeException('Unknown algorithm'),
    };
}
