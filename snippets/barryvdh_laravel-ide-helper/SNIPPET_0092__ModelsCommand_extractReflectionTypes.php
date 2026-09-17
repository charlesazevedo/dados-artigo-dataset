<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0092
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1802-1818
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function extractReflectionTypes(ReflectionType $reflection_type): array
{
    if ($reflection_type instanceof ReflectionNamedType) {
        return [$this->getReflectionNamedType($reflection_type)];
    }
    if ($reflection_type instanceof \ReflectionIntersectionType) {
        return [$this->formatIntersectionType($reflection_type)];
    }
    if ($reflection_type instanceof \ReflectionUnionType) {
        return $this->extractUnionTypes($reflection_type);
    }
    // Unknown type - return empty array as fallback
    return [];
}
