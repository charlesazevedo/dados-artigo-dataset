<?php
/**
 * lcobucci_jwt:SNIPPET_0064
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/DataSet.php
 * Linhas ......: 8-37
 * Tipo ........: class
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class DataSet
{
    /** @param array<non-empty-string, mixed> $data */
    public function __construct(private array $data, private string $encoded)
    {
    }
    /** @param non-empty-string $name */
    public function get(string $name, mixed $default = null): mixed
    {
        return $this->data[$name] ?? $default;
    }
    /** @param non-empty-string $name */
    public function has(string $name): bool
    {
        return array_key_exists($name, $this->data);
    }
    /** @return array<non-empty-string, mixed> */
    public function all(): array
    {
        return $this->data;
    }
    public function toString(): string
    {
        return $this->encoded;
    }
}
