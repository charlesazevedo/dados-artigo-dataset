<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0091
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Generic.php
 * Linhas ......: 49-61
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Creates a new tag that represents any unknown tag type.
 *
 * @return static
 */
public static function create(string $body, string $name = '', ?DescriptionFactory $descriptionFactory = null, ?TypeContext $context = null): self
{
    Assert::stringNotEmpty($name);
    Assert::notNull($descriptionFactory);
    $description = $body !== '' ? $descriptionFactory->create($body, $context) : null;
    return new static($name, $description);
}
