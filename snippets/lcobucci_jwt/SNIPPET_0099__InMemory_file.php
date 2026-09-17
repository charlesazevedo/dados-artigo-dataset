<?php
/**
 * lcobucci_jwt:SNIPPET_0099
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Key/InMemory.php
 * Linhas ......: 61-79
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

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
