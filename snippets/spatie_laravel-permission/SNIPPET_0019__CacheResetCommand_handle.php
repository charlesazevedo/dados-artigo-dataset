<?php
/**
 * spatie_laravel-permission:SNIPPET_0019
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/CacheResetCommand.php
 * Linhas ......: 14-26
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function handle(): int
{
    $permissionRegistrar = app(PermissionRegistrar::class);
    $cacheExists = $permissionRegistrar->getCacheRepository()->has($permissionRegistrar->cacheKey);
    if ($permissionRegistrar->forgetCachedPermissions()) {
        $this->info('Permission cache flushed.');
    } elseif ($cacheExists) {
        $this->error('Unable to flush cache.');
    }
    return self::SUCCESS;
}
