<?php
/**
 * spatie_laravel-permission:SNIPPET_0117
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionServiceProvider.php
 * Linhas ......: 63-66
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function bladeMethodWrapper(string $method, mixed $role, ?string $guard = null): bool
{
    return auth($guard)->check() && auth($guard)->user()->{$method}($role);
}
