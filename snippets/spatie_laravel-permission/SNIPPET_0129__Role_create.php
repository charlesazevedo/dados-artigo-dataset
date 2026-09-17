<?php
/**
 * spatie_laravel-permission:SNIPPET_0129
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Role.php
 * Linhas ......: 56-80
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling, Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return RoleContract|Role
 *
 * @throws RoleAlreadyExists
 */
public static function create(array $attributes = [])
{
    $attributes['guard_name'] ??= Guard::getDefaultName(static::class);
    $attributes['name'] = enum_value($attributes['name']);
    $params = ['name' => $attributes['name'], 'guard_name' => $attributes['guard_name']];
    $registrar = app(PermissionRegistrar::class);
    if ($registrar->teams) {
        $teamsKey = $registrar->teamsKey;
        if (array_key_exists($teamsKey, $attributes)) {
            $params[$teamsKey] = $attributes[$teamsKey];
        } else {
            $attributes[$teamsKey] = getPermissionsTeamId();
        }
    }
    if (static::findByParam($params)) {
        throw RoleAlreadyExists::create($attributes['name'], $attributes['guard_name']);
    }
    return static::query()->create($attributes);
}
