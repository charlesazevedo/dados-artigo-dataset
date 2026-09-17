<?php
/**
 * lcobucci_jwt:SNIPPET_0003
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Keys.php
 * Linhas ......: 37-56
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

#[PHPUnit\BeforeClass]
public static function createEcdsaKeys(): void
{
    if (isset(static::$ecdsaKeys)) {
        return;
    }
    static::$ecdsaKeys = ['private' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/private.key'), 'private-params' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/private2.key'), 'public1' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/public1.key'), 'public2' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/public2.key'), 'public-params' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/public3.key'), 'private_ec384' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/private_ec384.key'), 'public_ec384' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/public_ec384.key'), 'private_ec512' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/private_ec512.key'), 'public_ec512' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/public_ec512.key'), 'public2_ec512' => Key\InMemory::file(__DIR__ . '/_keys/ecdsa/public2_ec512.key')];
}
