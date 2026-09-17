<?php
/**
 * spatie_laravel-permission:SNIPPET_0103
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 81-98
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getCacheStoreFromConfig(): Repository
{
    // the 'default' fallback here is from the permission.php config file,
    // where 'default' means to use config(cache.default)
    $cacheDriver = config('permission.cache.store', 'default');
    // when 'default' is specified, no action is required since we already have the default instance
    if ($cacheDriver === 'default') {
        return $this->cacheManager->store();
    }
    // if an undefined cache store is specified, fallback to 'array' which is Laravel's closest equiv to 'none'
    if (!array_key_exists($cacheDriver, config('cache.stores'))) {
        $cacheDriver = 'array';
    }
    return $this->cacheManager->store($cacheDriver);
}
