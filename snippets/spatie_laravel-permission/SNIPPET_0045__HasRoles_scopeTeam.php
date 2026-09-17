<?php
/**
 * spatie_laravel-permission:SNIPPET_0045
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 151-175
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Scope the model query to certain teams only.
 *
 * @param  int|string|array|Model|Collection  $teams
 */
public function scopeTeam(Builder $query, $teams, bool $without = false): Builder
{
    $teamModel = Config::teamModel();
    if ($teams instanceof Collection) {
        $teams = $teams->all();
    }
    $teamIds = array_map(fn($team) => $team instanceof $teamModel ? $team->getKey() : $team, Arr::wrap($teams));
    $pivotTable = Config::modelHasRolesTable();
    $morphKey = Config::morphKey();
    $teamsKey = Config::teamForeignKey();
    return $query->{!$without ? 'whereExists' : 'whereNotExists'}(fn($subQuery) => $subQuery->from($pivotTable)->whereColumn($morphKey, $query->getModel()->getQualifiedKeyName())->where('model_type', $query->getModel()->getMorphClass())->whereIn($teamsKey, $teamIds));
}
