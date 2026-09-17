<?php
/**
 * spatie_laravel-permission:SNIPPET_0108
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 222-238
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the permissions based on the passed params.
 */
public function getPermissions(array $params = [], bool $onlyOne = false): Collection
{
    $this->loadPermissions();
    $method = $onlyOne ? 'first' : 'filter';
    $permissions = $this->permissions->{$method}(static function ($permission) use ($params) {
        return array_all($params, fn($value, $attr) => $permission->getAttribute($attr) == $value);
    });
    if ($onlyOne) {
        $permissions = new Collection($permissions ? [$permissions] : []);
    }
    return $permissions;
}
