<?php
/**
 * vlucas_phpdotenv:SNIPPET_0013
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/RepositoryBuilder.php
 * Linhas ......: 141-160
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Creates a repository builder with the given reader added.
 *
 * Accepts either a reader instance, or a class-string for an adapter. If
 * the adapter is not supported, then we silently skip adding it.
 *
 * @param \Dotenv\Repository\Adapter\ReaderInterface|string $reader
 *
 * @throws \InvalidArgumentException
 *
 * @return \Dotenv\Repository\RepositoryBuilder
 */
public function addReader($reader)
{
    if (!(\is_string($reader) && self::isAnAdapterClass($reader)) && !$reader instanceof ReaderInterface) {
        throw new InvalidArgumentException(\sprintf('Expected either an instance of %s or a class-string implementing %s', ReaderInterface::class, AdapterInterface::class));
    }
    $optional = Some::create($reader)->flatMap(static function ($reader) {
        return \is_string($reader) ? $reader::create() : Some::create($reader);
    });
    $readers = \array_merge($this->readers, \iterator_to_array($optional));
    return new self($readers, $this->writers, $this->immutable, $this->allowList);
}
