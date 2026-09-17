<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0095
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1849-1857
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getReflectionNamedType(ReflectionNamedType $paramType): string
{
    $parameterName = $paramType->getName();
    if (!$paramType->isBuiltin() && $paramType->getName() !== 'static') {
        $parameterName = '\\' . $parameterName;
    }
    return $parameterName;
}
