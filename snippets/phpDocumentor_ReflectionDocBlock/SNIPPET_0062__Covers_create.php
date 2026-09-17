<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0062
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Covers.php
 * Linhas ......: 45-61
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function create(string $body, ?DescriptionFactory $descriptionFactory = null, ?FqsenResolver $resolver = null, ?TypeContext $context = null): self
{
    Assert::stringNotEmpty($body);
    Assert::notNull($descriptionFactory);
    Assert::notNull($resolver);
    $parts = Utils::pregSplit('/\s+/Su', $body, 2);
    return new static(self::resolveFqsen($parts[0], $resolver, $context), $descriptionFactory->create($parts[1] ?? '', $context));
}
