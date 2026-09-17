<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0068
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/See.php
 * Linhas ......: 49-66
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function create(string $body, ?FqsenResolver $typeResolver = null, ?DescriptionFactory $descriptionFactory = null, ?TypeContext $context = null): self
{
    Assert::notNull($descriptionFactory);
    $parts = Utils::pregSplit('/\s+/Su', $body, 2);
    $description = isset($parts[1]) ? $descriptionFactory->create($parts[1], $context) : null;
    // https://tools.ietf.org/html/rfc2396#section-3
    if (preg_match('#\w://\w#', $parts[0])) {
        return new static(new Url($parts[0]), $description);
    }
    return new static(new FqsenRef(self::resolveFqsen($parts[0], $typeResolver, $context)), $description);
}
