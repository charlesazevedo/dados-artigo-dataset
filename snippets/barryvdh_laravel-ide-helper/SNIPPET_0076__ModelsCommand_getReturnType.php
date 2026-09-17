<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0076
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1393-1401
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getReturnType(\ReflectionMethod $reflection): ?string
{
    $type = $this->getReturnTypeFromDocBlock($reflection);
    if ($type) {
        return $type;
    }
    return $this->getReturnTypeFromReflection($reflection);
}
