<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0080
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1476-1492
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getReturnTypeFromReflection(\ReflectionMethod $reflection): ?string
{
    $returnType = $reflection->getReturnType();
    if (!$returnType) {
        return null;
    }
    $types = $this->extractReflectionTypes($returnType);
    $type = implode('|', $types);
    if ($returnType->allowsNull()) {
        $type .= '|null';
    }
    return $type;
}
