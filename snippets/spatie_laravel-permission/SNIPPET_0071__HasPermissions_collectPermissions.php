<?php
/**
 * spatie_laravel-permission:SNIPPET_0071
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 358-379
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns array of permissions ids
 *
 * @param  string|int|array|Permission|Collection|BackedEnum  $permissions
 */
private function collectPermissions(...$permissions): array
{
    return collect($permissions)->flatten()->reduce(function ($array, $permission) {
        if ($permission === null || $permission === '') {
            return $array;
        }
        $permission = $this->getStoredPermission($permission);
        if (!$permission instanceof Permission) {
            return $array;
        }
        if (!in_array($permission->getKey(), $array)) {
            $this->ensureModelSharesGuard($permission);
            $array[] = $permission->getKey();
        }
        return $array;
    }, []);
}
