<?php
/**
 * spatie_laravel-permission:SNIPPET_0122
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Permission.php
 * Linhas ......: 52-65
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return PermissionContract|Permission
 *
 * @throws PermissionAlreadyExists
 */
public static function create(array $attributes = [])
{
    $attributes['guard_name'] ??= Guard::getDefaultName(static::class);
    $attributes['name'] = enum_value($attributes['name']);
    $permission = static::getPermission(['name' => $attributes['name'], 'guard_name' => $attributes['guard_name']]);
    if ($permission) {
        throw PermissionAlreadyExists::create($attributes['name'], $attributes['guard_name']);
    }
    return static::query()->create($attributes);
}
