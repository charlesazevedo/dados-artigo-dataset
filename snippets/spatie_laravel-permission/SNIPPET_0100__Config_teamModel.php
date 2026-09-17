<?php
/**
 * spatie_laravel-permission:SNIPPET_0100
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Support/Config.php
 * Linhas ......: 29-40
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return class-string<Model>
 */
public static function teamModel(): string
{
    self::ensureTeamsEnabled();
    $teamModel = app(PermissionRegistrar::class)->getTeamClass();
    if (!$teamModel) {
        throw TeamModelNotConfigured::create();
    }
    return $teamModel;
}
