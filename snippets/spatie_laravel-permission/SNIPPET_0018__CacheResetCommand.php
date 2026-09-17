<?php
/**
 * spatie_laravel-permission:SNIPPET_0018
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/CacheResetCommand.php
 * Linhas ......: 8-27
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class CacheResetCommand extends Command
{
    protected $signature = 'permission:cache-reset';
    protected $description = 'Reset the permission cache';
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
}
