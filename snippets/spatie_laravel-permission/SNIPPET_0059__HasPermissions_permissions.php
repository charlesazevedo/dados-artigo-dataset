<?php
/**
 * spatie_laravel-permission:SNIPPET_0059
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 83-101
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * A model may have multiple direct permissions.
 */
public function permissions(): BelongsToMany
{
    $relation = $this->morphToMany(Config::permissionModel(), 'model', Config::modelHasPermissionsTable(), Config::morphKey(), app(PermissionRegistrar::class)->pivotPermission);
    if (!Config::teamsEnabled()) {
        return $relation;
    }
    $teamsKey = Config::teamForeignKey();
    $relation->withPivot($teamsKey);
    return $relation->wherePivot($teamsKey, getPermissionsTeamId());
}
