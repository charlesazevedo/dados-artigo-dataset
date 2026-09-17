<?php
/**
 * spatie_laravel-permission:SNIPPET_0065
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 252-259
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * An alias to hasPermissionTo(), but avoids throwing an exception.
 *
 * @param  string|int|Permission|BackedEnum  $permission
 */
public function checkPermissionTo($permission, ?string $guardName = null): bool
{
    try {
        return $this->hasPermissionTo($permission, $guardName);
    } catch (PermissionDoesNotExist $e) {
        return false;
    }
}
