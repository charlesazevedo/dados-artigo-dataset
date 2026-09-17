<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0110
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Macro.php
 * Linhas ......: 110-125
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function formatUnionType(\ReflectionUnionType $type): string
{
    return Collection::make($type->getTypes())->map(function (\ReflectionType $inner) {
        if ($inner instanceof \ReflectionNamedType) {
            return $inner->getName();
        }
        if ($inner instanceof \ReflectionIntersectionType) {
            return $this->formatIntersectionType($inner);
        }
        // ReflectionUnionType cannot be nested per PHP's DNF rules
        return null;
    })->filter()->implode('|');
}
