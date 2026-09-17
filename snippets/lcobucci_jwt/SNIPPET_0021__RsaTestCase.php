<?php
/**
 * lcobucci_jwt:SNIPPET_0021
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Signer/Rsa/RsaTestCase.php
 * Linhas ......: 23-137
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract class RsaTestCase extends TestCase
{
    use Keys;
    abstract protected function algorithm(): Rsa;
    abstract protected function algorithmId(): string;
    abstract protected function signatureAlgorithm(): int;
    #[PHPUnit\After]
    final public function clearOpenSSLErrors(): void
    {
        // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedWhile
        while (openssl_error_string()) {
        }
    }
    #[PHPUnit\Test]
    final public function algorithmIdMustBeCorrect(): void
    {
        self::assertSame($this->algorithmId(), $this->algorithm()->algorithmId());
    }
    #[PHPUnit\Test]
    final public function signatureAlgorithmMustBeCorrect(): void
    {
        self::assertSame($this->signatureAlgorithm(), $this->algorithm()->algorithm());
    }
    #[PHPUnit\Test]
    public function signShouldReturnAValidOpensslSignature(): void
    {
        $payload = 'testing';
        $signature = $this->algorithm()->sign($payload, self::$rsaKeys['private']);
        $publicKey = openssl_pkey_get_public(self::$rsaKeys['public']->contents());
        assert($publicKey instanceof OpenSSLAsymmetricKey);
        self::assertSame(1, openssl_verify($payload, $signature, $publicKey, $this->signatureAlgorithm()));
    }
    #[PHPUnit\Test]
    public function signShouldRaiseAnExceptionWhenKeyIsNotParseable(): void
    {
        $this->expectException(InvalidKeyProvided::class);
        $this->expectExceptionMessage('It was not possible to parse your key, reason:' . PHP_EOL . '* error:');
        $this->algorithm()->sign('testing', InMemory::plainText('blablabla'));
    }
    #[PHPUnit\Test]
    public function allOpenSSLErrorsShouldBeOnTheErrorMessage(): void
    {
        // Injects a random OpenSSL error message
        openssl_pkey_get_private('blahblah');
        $this->expectException(InvalidKeyProvided::class);
        $this->expectExceptionMessageMatches('/^.* reason:(' . PHP_EOL . '\* error:.*){2,}/');
        $this->algorithm()->sign('testing', InMemory::plainText('blablabla'));
    }
    #[PHPUnit\Test]
    public function signShouldRaiseAnExceptionWhenKeyTypeIsNotRsa(): void
    {
        $this->expectException(InvalidKeyProvided::class);
        $this->expectExceptionMessage('The type of the provided key is not "RSA", "EC" provided');
        $this->algorithm()->sign('testing', self::$ecdsaKeys['private']);
    }
    #[PHPUnit\Test]
    public function signShouldRaiseAnExceptionWhenKeyLengthIsBelowMinimum(): void
    {
        $this->expectException(InvalidKeyProvided::class);
        $this->expectExceptionMessage('Key provided is shorter than 2048 bits, only 512 bits provided');
        $this->algorithm()->sign('testing', self::$rsaKeys['private_short']);
    }
    #[PHPUnit\Test]
    public function verifyShouldReturnTrueWhenSignatureIsValid(): void
    {
        $payload = 'testing';
        $privateKey = openssl_pkey_get_private(self::$rsaKeys['private']->contents());
        assert($privateKey instanceof OpenSSLAsymmetricKey);
        $signature = '';
        openssl_sign($payload, $signature, $privateKey, $this->signatureAlgorithm());
        self::assertTrue($this->algorithm()->verify($signature, $payload, self::$rsaKeys['public']));
    }
    #[PHPUnit\Test]
    public function verifyShouldRaiseAnExceptionWhenKeyIsNotParseable(): void
    {
        $this->expectException(InvalidKeyProvided::class);
        $this->expectExceptionMessage('It was not possible to parse your key, reason:' . PHP_EOL . '* error:');
        $this->algorithm()->verify('testing', 'testing', InMemory::plainText('blablabla'));
    }
    #[PHPUnit\Test]
    public function verifyShouldRaiseAnExceptionWhenKeyTypeIsNotRsa(): void
    {
        $this->expectException(InvalidKeyProvided::class);
        $this->expectExceptionMessage('It was not possible to parse your key');
        $this->algorithm()->verify('testing', 'testing', self::$ecdsaKeys['private']);
    }
}
