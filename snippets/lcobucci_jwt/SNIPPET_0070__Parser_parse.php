<?php
/**
 * lcobucci_jwt:SNIPPET_0070
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Parser.php
 * Linhas ......: 26-49
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function parse(string $jwt): TokenInterface
{
    [$encodedHeaders, $encodedClaims, $encodedSignature] = $this->splitJwt($jwt);
    if ($encodedHeaders === '') {
        throw InvalidTokenStructure::missingHeaderPart();
    }
    if ($encodedClaims === '') {
        throw InvalidTokenStructure::missingClaimsPart();
    }
    if ($encodedSignature === '') {
        throw InvalidTokenStructure::missingSignaturePart();
    }
    $header = $this->parseHeader($encodedHeaders);
    return new Plain(new DataSet($header, $encodedHeaders), new DataSet($this->parseClaims($encodedClaims), $encodedClaims), $this->parseSignature($encodedSignature));
}
