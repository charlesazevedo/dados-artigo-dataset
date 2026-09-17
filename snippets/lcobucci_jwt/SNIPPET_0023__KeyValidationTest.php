<?php
/**
 * lcobucci_jwt:SNIPPET_0023
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Signer/Rsa/KeyValidationTest.php
 * Linhas ......: 16-50
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

#[PHPUnit\CoversClass(OpenSSL::class)]
#[PHPUnit\CoversClass(CannotSignPayload::class)]
#[PHPUnit\UsesClass(InMemory::class)]
final class KeyValidationTest extends TestCase
{
    #[PHPUnit\After]
    public function clearOpenSSLErrors(): void
    {
        // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedWhile
        while (openssl_error_string()) {
        }
    }
    #[PHPUnit\Test]
    public function signShouldRaiseAnExceptionWhenKeyIsInvalid(): void
    {
        $key = <<<'KEY'
        -----BEGIN RSA PRIVATE KEY-----
        MGECAQACEQC4MRKSVsq5XnRBrJoX6+rnAgMBAAECECO8SZkgw6Yg66A6SUly/3kC
        CQDtPXZtCQWJuwIJAMbBu17GDOrFAggopfhNlFcjkwIIVjb7G+U0/TECCEERyvxP
        TWdN
        -----END RSA PRIVATE KEY-----
        KEY;
        $this->expectException(CannotSignPayload::class);
        $this->expectExceptionMessage('There was an error while creating the signature:' . PHP_EOL . '* error:');
        $void = $this->algorithm()->sign('testing', InMemory::plainText($key));
    }
    private function algorithm(): OpenSSL
    {
        return new KeyValidationSigner();
    }
}
