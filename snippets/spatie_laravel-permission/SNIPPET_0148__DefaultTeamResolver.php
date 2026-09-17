<?php
/**
 * spatie_laravel-permission:SNIPPET_0148
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/DefaultTeamResolver.php
 * Linhas ......: 8-24
 * Tipo ........: class
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class DefaultTeamResolver implements PermissionsTeamResolver
{
    protected int|string|null $teamId = null;
    public function setPermissionsTeamId(int|string|Model|null $id): void
    {
        if ($id instanceof Model) {
            $id = $id->getKey();
        }
        $this->teamId = $id;
    }
    public function getPermissionsTeamId(): int|string|null
    {
        return $this->teamId;
    }
}
