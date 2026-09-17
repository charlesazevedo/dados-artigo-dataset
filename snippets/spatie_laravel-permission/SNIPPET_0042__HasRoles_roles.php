<?php
/**
 * spatie_laravel-permission:SNIPPET_0042
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 56-76
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * A model may have multiple roles.
 */
public function roles(): BelongsToMany
{
    $relation = $this->morphToMany(Config::roleModel(), 'model', Config::modelHasRolesTable(), Config::morphKey(), app(PermissionRegistrar::class)->pivotRole);
    if (!Config::teamsEnabled()) {
        return $relation;
    }
    $teamsKey = Config::teamForeignKey();
    $relation->withPivot($teamsKey);
    $teamField = Config::rolesTable() . '.' . $teamsKey;
    return $relation->wherePivot($teamsKey, getPermissionsTeamId())->where(fn($q) => $q->whereNull($teamField)->orWhere($teamField, getPermissionsTeamId()));
}
