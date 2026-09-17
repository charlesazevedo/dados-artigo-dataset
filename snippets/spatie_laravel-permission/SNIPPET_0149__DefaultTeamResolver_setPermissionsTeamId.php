<?php
/**
 * spatie_laravel-permission:SNIPPET_0149
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/DefaultTeamResolver.php
 * Linhas ......: 12-18
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function setPermissionsTeamId(int|string|Model|null $id): void
{
    if ($id instanceof Model) {
        $id = $id->getKey();
    }
    $this->teamId = $id;
}
