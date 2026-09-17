<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0061
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 552-559
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Wraps a bare intersection type in parentheses for correct DNF syntax.
 *
 * For example, `A&B` becomes `(A&B)` so that adding `|null` produces
 * `(A&B)|null` instead of the ambiguous `A&B|null`.
 * Types that are already parenthesized or contain union types are returned as-is.
 */
protected function wrapIntersectionType(string $type): string
{
    if (str_contains($type, '&') && !str_contains($type, '|') && $type[0] !== '(') {
        return '(' . $type . ')';
    }
    return $type;
}
