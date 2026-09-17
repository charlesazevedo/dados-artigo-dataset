<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0117
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 117-133
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Long Line, Static Coupling, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function detectHelpers()
{
    $helpers = $this->helpers;
    $replacements = ['($guard is null ? \Illuminate\Contracts\Auth\Factory : \Illuminate\Contracts\Auth\StatefulGuard)' => '\Auth'];
    foreach ($replacements as $search => $replace) {
        $helpers = Str::replace("@return {$search}", "@return {$replace}|{$search}", $helpers);
    }
    return $helpers;
}
