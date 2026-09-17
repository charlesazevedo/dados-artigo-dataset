<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0085
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1579-1582
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function isInboundCast(string $type): bool
{
    return class_exists($type) && is_subclass_of($type, CastsInboundAttributes::class);
}
