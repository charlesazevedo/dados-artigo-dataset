<?php
/**
 * spatie_laravel-permission:SNIPPET_0016
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/ContentPolicy.php
 * Linhas ......: 9-12
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function before(Authorizable $user, string $ability): ?bool
{
    return $user->hasRole('testAdminRole', 'admin') ?: null;
}
