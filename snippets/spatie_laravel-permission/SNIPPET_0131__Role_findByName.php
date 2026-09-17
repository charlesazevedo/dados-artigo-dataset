<?php
/**
 * spatie_laravel-permission:SNIPPET_0131
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Role.php
 * Linhas ......: 118-130
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Find a role by its name and guard name.
 *
 * @return RoleContract|Role
 *
 * @throws RoleDoesNotExist
 */
public static function findByName(BackedEnum|string $name, ?string $guardName = null): RoleContract
{
    $name = enum_value($name);
    $guardName ??= Guard::getDefaultName(static::class);
    $role = static::findByParam(['name' => $name, 'guard_name' => $guardName]);
    if (!$role) {
        throw RoleDoesNotExist::named($name, $guardName);
    }
    return $role;
}
