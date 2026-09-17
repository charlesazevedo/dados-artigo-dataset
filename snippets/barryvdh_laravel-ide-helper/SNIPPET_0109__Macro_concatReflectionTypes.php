<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0109
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Macro.php
 * Linhas ......: 92-108
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function concatReflectionTypes(?\ReflectionType $type): string
{
    if ($type instanceof \ReflectionNamedType) {
        return $type->getName();
    }
    if ($type instanceof \ReflectionIntersectionType) {
        return $this->formatIntersectionType($type);
    }
    if ($type instanceof \ReflectionUnionType) {
        return $this->formatUnionType($type);
    }
    // Unknown or null type
    return '';
}
