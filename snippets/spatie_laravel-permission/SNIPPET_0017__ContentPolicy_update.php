<?php
/**
 * spatie_laravel-permission:SNIPPET_0017
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/ContentPolicy.php
 * Linhas ......: 19-22
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function update($user, $modelRecord): bool
{
    return $user->id === $modelRecord->user_id || $user->can('edit-articles');
}
