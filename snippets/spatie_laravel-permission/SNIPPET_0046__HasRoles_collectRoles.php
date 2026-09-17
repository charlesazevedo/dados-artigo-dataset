<?php
/**
 * spatie_laravel-permission:SNIPPET_0046
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 192-210
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns array of role ids
 *
 * @param  string|int|array|Role|Collection|BackedEnum  $roles
 */
private function collectRoles(...$roles): array
{
    return collect($roles)->flatten()->reduce(function ($array, $role) {
        if ($role === null || $role === '') {
            return $array;
        }
        $role = $this->getStoredRole($role);
        if (!in_array($role->getKey(), $array)) {
            $this->ensureModelSharesGuard($role);
            $array[] = $role->getKey();
        }
        return $array;
    }, []);
}
