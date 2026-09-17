<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0008
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: tests/MacroTest.php
 * Linhas ......: 332-335
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getPhpDoc(ReflectionFunctionAbstract $method, ?ReflectionClass $class = null): DocBlock
{
    return (new Macro($method, $class ?? $method->getClosureScopeClass()))->phpdoc;
}
