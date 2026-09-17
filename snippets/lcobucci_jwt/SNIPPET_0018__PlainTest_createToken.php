<?php
/**
 * lcobucci_jwt:SNIPPET_0018
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Token/PlainTest.php
 * Linhas ......: 31-41
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function createToken(?DataSet $headers = null, ?DataSet $claims = null, ?Signature $signature = null): Plain
{
    return new Plain($headers ?? $this->headers, $claims ?? $this->claims, $signature ?? $this->signature);
}
