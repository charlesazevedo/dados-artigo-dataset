<?php
/**
 * spatie_laravel-permission:SNIPPET_0031
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/CreateRoleCommand.php
 * Linhas ......: 49-66
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function makePermissions(?string $string = null): ?Collection
{
    if (empty($string)) {
        return null;
    }
    $permissionClass = app(PermissionContract::class);
    $permissions = explode('|', $string);
    $models = [];
    foreach ($permissions as $permission) {
        $models[] = $permissionClass::findOrCreate(trim($permission), $this->argument('guard'));
    }
    return collect($models);
}
