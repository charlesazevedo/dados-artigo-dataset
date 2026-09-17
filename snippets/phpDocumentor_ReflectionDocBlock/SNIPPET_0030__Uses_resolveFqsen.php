<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0030
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Uses.php
 * Linhas ......: 62-73
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private static function resolveFqsen(string $parts, ?FqsenResolver $fqsenResolver, ?TypeContext $context): Fqsen
{
    Assert::notNull($fqsenResolver);
    $fqsenParts = explode('::', $parts);
    $resolved = $fqsenResolver->resolve($fqsenParts[0], $context);
    if (!array_key_exists(1, $fqsenParts)) {
        return $resolved;
    }
    return new Fqsen($resolved . '::' . $fqsenParts[1]);
}
