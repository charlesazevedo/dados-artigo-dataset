<?php
/**
 * spatie_laravel-permission:SNIPPET_0099
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Support/Config.php
 * Linhas ......: 19-24
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function ensureTeamsEnabled(): void
{
    if (!self::teamsEnabled()) {
        throw TeamsNotEnabled::create();
    }
}
