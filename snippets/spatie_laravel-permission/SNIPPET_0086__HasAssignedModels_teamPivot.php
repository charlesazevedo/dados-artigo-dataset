<?php
/**
 * spatie_laravel-permission:SNIPPET_0086
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasAssignedModels.php
 * Linhas ......: 134-141
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return array<string, int|string|null>
 */
private function teamPivot(): array
{
    if (!Config::teamsEnabled()) {
        return [];
    }
    return [Config::teamForeignKey() => getPermissionsTeamId()];
}
