<?php
/**
 * lcobucci_jwt:SNIPPET_0119
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/OpenSSL.php
 * Linhas ......: 106-115
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function fullOpenSSLErrorString(): string
{
    $error = '';
    while ($msg = openssl_error_string()) {
        $error .= PHP_EOL . '* ' . $msg;
    }
    return $error;
}
