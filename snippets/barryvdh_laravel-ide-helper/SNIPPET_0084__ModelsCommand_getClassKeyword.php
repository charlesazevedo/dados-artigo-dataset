<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0084
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1566-1577
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param ReflectionClass $reflection
 * @return string
 */
protected function getClassKeyword(ReflectionClass $reflection)
{
    if ($reflection->isFinal()) {
        $keyword = 'final ';
    } elseif ($reflection->isAbstract()) {
        $keyword = 'abstract ';
    } else {
        $keyword = '';
    }
    return $keyword;
}
