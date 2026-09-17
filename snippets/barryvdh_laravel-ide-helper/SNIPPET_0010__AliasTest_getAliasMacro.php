<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0010
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: tests/AliasTest.php
 * Linhas ......: 101-111
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getAliasMacro(Alias $alias, string $class, string $method): ?Macro
{
    return Arr::first($alias->getMethods(), function ($macro) use ($class, $method) {
        return $macro instanceof Macro && $macro->getDeclaringClass() === "\\{$class}" && $macro->getName() === $method;
    });
}
