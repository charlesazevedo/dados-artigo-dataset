<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0046
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Source.php
 * Linhas ......: 50-73
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function create(string $body, ?DescriptionFactory $descriptionFactory = null, ?TypeContext $context = null): self
{
    Assert::stringNotEmpty($body);
    Assert::notNull($descriptionFactory);
    $startingLine = 1;
    $lineCount = null;
    $description = null;
    // Starting line / Number of lines / Description
    if (preg_match('/^([1-9]\d*)\s*(?:((?1))\s+)?(.*)$/sux', $body, $matches)) {
        $startingLine = (int) $matches[1];
        if (isset($matches[2]) && $matches[2] !== '') {
            $lineCount = (int) $matches[2];
        }
        $description = $matches[3];
    }
    return new static($startingLine, $lineCount, $descriptionFactory->create($description ?? '', $context));
}
