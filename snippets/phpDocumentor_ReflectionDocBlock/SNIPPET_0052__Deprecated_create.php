<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0052
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Deprecated.php
 * Linhas ......: 60-83
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return static
 */
public static function create(?string $body, ?DescriptionFactory $descriptionFactory = null, ?TypeContext $context = null): self
{
    if ($body === null || $body === '') {
        return new static();
    }
    $matches = [];
    if (!preg_match('/^(' . self::REGEX_VECTOR . ')\s*(.+)?$/sux', $body, $matches)) {
        return new static(null, $descriptionFactory !== null ? $descriptionFactory->create($body, $context) : null);
    }
    Assert::notNull($descriptionFactory);
    return new static($matches[1], $descriptionFactory->create($matches[2] ?? '', $context));
}
