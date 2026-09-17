<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0094
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1839-1847
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Type Inconsistency, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function formatIntersectionType(\ReflectionIntersectionType $intersection_type): string
{
    $parts = [];
    foreach ($intersection_type->getTypes() as $type) {
        $parts[] = $this->getReflectionNamedType($type);
    }
    return '(' . implode('&', $parts) . ')';
}
