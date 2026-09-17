<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0093
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1820-1837
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function extractUnionTypes(\ReflectionUnionType $union_type): array
{
    $types = [];
    foreach ($union_type->getTypes() as $inner_type) {
        if ($inner_type instanceof ReflectionNamedType) {
            if ($inner_type->getName() === 'null') {
                continue;
            }
            $types[] = $this->getReflectionNamedType($inner_type);
        } elseif ($inner_type instanceof \ReflectionIntersectionType) {
            $types[] = $this->formatIntersectionType($inner_type);
        }
        // ReflectionUnionType cannot be nested per PHP's DNF rules
    }
    return $types;
}
