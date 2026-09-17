<?php
/**
 * spatie_laravel-permission:SNIPPET_0044
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 125-144
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * A model may be part of multiple teams.
 *
 * When the teams feature is disabled this returns an empty BelongsToMany so
 * tooling that introspects model relations (e.g. ide-helper:models) does not
 * break. Querying it is a no-op and produces no rows.
 */
public function teams(): BelongsToMany
{
    if (!Config::teamsEnabled()) {
        return $this->morphToMany(Config::permissionModel(), 'model', Config::modelHasRolesTable(), Config::morphKey(), Config::teamForeignKey())->whereRaw('1 = 0');
    }
    return $this->morphToMany(Config::teamModel(), 'model', Config::modelHasRolesTable(), Config::morphKey(), Config::teamForeignKey())->distinct();
}
