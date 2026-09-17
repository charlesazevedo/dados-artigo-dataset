<?php
/**
 * spatie_laravel-permission:SNIPPET_0133
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Role.php
 * Linhas ......: 155-175
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Find or create role by its name (and optionally guardName).
 *
 * @return RoleContract|Role
 */
public static function findOrCreate(BackedEnum|string $name, ?string $guardName = null): RoleContract
{
    $name = enum_value($name);
    $guardName ??= Guard::getDefaultName(static::class);
    $attributes = ['name' => $name, 'guard_name' => $guardName];
    $role = static::findByParam($attributes);
    if (!$role) {
        $registrar = app(PermissionRegistrar::class);
        if ($registrar->teams) {
            $teamsKey = $registrar->teamsKey;
            $attributes[$teamsKey] = getPermissionsTeamId();
        }
        return static::query()->create($attributes);
    }
    return $role;
}
