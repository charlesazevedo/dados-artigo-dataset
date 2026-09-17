<?php
/**
 * lcobucci_jwt:SNIPPET_0098
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Key/InMemory.php
 * Linhas ......: 16-98
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class InMemory implements Key
{
    /** @param non-empty-string $contents */
    private function __construct(
        #[SensitiveParameter]
        public string $contents,
        #[SensitiveParameter]
        public string $passphrase
    )
    {
    }
    /** @param non-empty-string $contents */
    public static function plainText(
        #[SensitiveParameter]
        string $contents,
        #[SensitiveParameter]
        string $passphrase = ''
    ): self
    {
        self::guardAgainstEmptyKey($contents);
        // @phpstan-ignore staticMethod.alreadyNarrowedType
        return new self($contents, $passphrase);
    }
    /** @param non-empty-string $contents */
    public static function base64Encoded(
        #[SensitiveParameter]
        string $contents,
        #[SensitiveParameter]
        string $passphrase = ''
    ): self
    {
        $decoded = SodiumBase64Polyfill::base642bin($contents, SodiumBase64Polyfill::SODIUM_BASE64_VARIANT_ORIGINAL);
        self::guardAgainstEmptyKey($decoded);
        // @phpstan-ignore staticMethod.alreadyNarrowedType
        return new self($decoded, $passphrase);
    }
    /**
     * @param non-empty-string $path
     *
     * @throws FileCouldNotBeRead
     */
    public static function file(
        string $path,
        #[SensitiveParameter]
        string $passphrase = ''
    ): self
    {
        try {
            $file = new SplFileObject($path);
        } catch (Throwable $exception) {
            throw FileCouldNotBeRead::onPath($path, $exception);
        }
        $fileSize = $file->getSize();
        $contents = $fileSize > 0 ? $file->fread($file->getSize()) : '';
        assert(is_string($contents));
        self::guardAgainstEmptyKey($contents);
        return new self($contents, $passphrase);
    }
    /** @phpstan-assert non-empty-string $contents */
    private static function guardAgainstEmptyKey(string $contents): void
    {
        if ($contents === '') {
            throw InvalidKeyProvided::cannotBeEmpty();
        }
    }
    public function contents(): string
    {
        return $this->contents;
    }
    public function passphrase(): string
    {
        return $this->passphrase;
    }
}
