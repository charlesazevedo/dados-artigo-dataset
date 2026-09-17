<?php
/**
 * spatie_laravel-permission:SNIPPET_0102
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 66-79
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function initializeCache(): void
{
    $this->cacheExpirationTime = config('permission.cache.expiration_time') ?: DateInterval::createFromDateString('24 hours');
    $this->teams = config('permission.teams', false);
    $this->teamsKey = config('permission.column_names.team_foreign_key', 'team_id');
    $this->cacheKey = config('permission.cache.key');
    $this->pivotRole = config('permission.column_names.role_pivot_key') ?: 'role_id';
    $this->pivotPermission = config('permission.column_names.permission_pivot_key') ?: 'permission_id';
    $this->cache = $this->getCacheStoreFromConfig();
}
