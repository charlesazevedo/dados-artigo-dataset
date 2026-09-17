<?php
/**
 * lcobucci_jwt:SNIPPET_0014
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Benchmark/AlgorithmsBench.php
 * Linhas ......: 119-137
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function resolveSigningKey(string $name): Key
{
    return match ($name) {
        'HS256' => InMemory::base64Encoded('n5p7sBK+dvBmSKNlQIFrsuB1cnmnwsxGyWXPgRSZtWY='),
        'HS384' => InMemory::base64Encoded('kNUb8KvJC+fvhPzIuimwWHleES3AAnUjI+UIWZyor5HT33st9KIjfPkgtfu60UL2'),
        'HS512' => InMemory::base64Encoded('OgXKIs+aZCQgXnDfi8mAFnWVo+Xn3JTR7BvT/j1Q1zP9oRx9xGg4jmpq00RsPPDclYi8+jRl664pu4d0zan2ow=='),
        'RS256', 'RS384', 'RS512' => InMemory::file(__DIR__ . '/Rsa/private.key'),
        'ES256' => InMemory::file(__DIR__ . '/Ecdsa/private-256.key'),
        'ES384' => InMemory::file(__DIR__ . '/Ecdsa/private-384.key'),
        'ES512' => InMemory::file(__DIR__ . '/Ecdsa/private-521.key'),
        'EdDSA' => InMemory::base64Encoded('K3NWT0XqaH+4jgi42gQmHnFE+HTPVhFYi3u4DFJ3OpRHRMt/aGRBoKD/Pt5H/iYgGCla7Q04CdjOUpLSrjZhtg=='),
        'BLAKE2B' => InMemory::base64Encoded('b6DNRcX2SFapbICe6lXWYoOZA+JXL/dvkfWiv2hJv3Y='),
        default => throw new RuntimeException('Unknown algorithm'),
    };
}
