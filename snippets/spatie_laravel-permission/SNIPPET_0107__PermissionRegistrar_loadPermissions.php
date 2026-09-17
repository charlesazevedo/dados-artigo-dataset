<?php
/**
 * spatie_laravel-permission:SNIPPET_0107
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 178-217
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Load permissions from cache
 * And turns permissions array into a \Illuminate\Database\Eloquent\Collection
 *
 * Thread-safe implementation to prevent race conditions in concurrent environments
 * (e.g., Laravel Octane, Swoole, parallel requests)
 */
private function loadPermissions(int $retries = 0): void
{
    // First check (without lock) - fast path for already loaded permissions
    if ($this->permissions) {
        return;
    }
    // Prevent concurrent loading using a flag-based lock
    // This protects against cache stampede and duplicate database queries
    if ($this->isLoadingPermissions && $retries < 10) {
        // Another thread is loading, wait and retry
        usleep(10000);
        // Wait 10ms
        $retries++;
        // After wait, recursively check again if permissions were loaded
        $this->loadPermissions($retries);
        return;
    }
    // Set loading flag to prevent concurrent loads
    $this->isLoadingPermissions = true;
    try {
        $this->permissions = $this->cache->remember($this->cacheKey, $this->cacheExpirationTime, fn() => $this->getSerializedPermissionsForCache());
        $this->alias = $this->permissions['alias'];
        $this->hydrateRolesCache();
        $this->permissions = $this->getHydratedPermissionCollection();
        $this->cachedRoles = $this->alias = $this->except = [];
    } finally {
        // Always release the loading flag, even if an exception occurs
        $this->isLoadingPermissions = false;
    }
}
