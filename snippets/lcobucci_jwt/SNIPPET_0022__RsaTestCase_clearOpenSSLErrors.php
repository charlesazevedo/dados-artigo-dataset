<?php
/**
 * lcobucci_jwt:SNIPPET_0022
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Signer/Rsa/RsaTestCase.php
 * Linhas ......: 33-39
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

#[PHPUnit\After]
final public function clearOpenSSLErrors(): void
{
    // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedWhile
    while (openssl_error_string()) {
    }
}
