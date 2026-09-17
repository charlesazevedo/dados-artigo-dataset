<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0002
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: tests/PayloadTest.php
 * Linhas ......: 52-73
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  array  $extraClaims
 * @return \Tymon\JWTAuth\Payload
 */
private function getTestPayload(array $extraClaims = [])
{
    $claims = [new Subject(1), new Issuer('http://example.com'), new Expiration($this->testNowTimestamp + 3600), new NotBefore($this->testNowTimestamp), new IssuedAt($this->testNowTimestamp), new JwtId('foo')];
    if ($extraClaims) {
        $claims = array_merge($claims, $extraClaims);
    }
    $collection = Collection::make($claims);
    $this->validator = Mockery::mock(PayloadValidator::class);
    $this->validator->shouldReceive('setRefreshFlow->check')->andReturn($collection);
    return new Payload($collection, $this->validator);
}
