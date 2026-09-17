<?php
/**
 * lcobucci_jwt:SNIPPET_0002
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Keys.php
 * Linhas ......: 20-35
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

#[PHPUnit\BeforeClass]
public static function createRsaKeys(): void
{
    if (isset(static::$rsaKeys)) {
        return;
    }
    static::$rsaKeys = ['private' => Key\InMemory::file(__DIR__ . '/_keys/rsa/private.key'), 'public' => Key\InMemory::file(__DIR__ . '/_keys/rsa/public.key'), 'encrypted-private' => Key\InMemory::file(__DIR__ . '/_keys/rsa/encrypted-private.key', 'testing'), 'encrypted-public' => Key\InMemory::file(__DIR__ . '/_keys/rsa/encrypted-public.key'), 'private_short' => Key\InMemory::file(__DIR__ . '/_keys/rsa/private_512.key'), 'public_short' => Key\InMemory::file(__DIR__ . '/_keys/rsa/public_512.key')];
}
