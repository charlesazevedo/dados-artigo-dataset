<?php
/**
 * spatie_laravel-permission:SNIPPET_0025
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/UpgradeForTeamsCommand.php
 * Linhas ......: 74-83
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getExistingMigrationsWarning(array $existingMigrations): string
{
    if (count($existingMigrations) > 1) {
        $base = "Setup teams migrations already exist.\nFollowing files were found: ";
    } else {
        $base = "Setup teams migration already exists.\nFollowing file was found: ";
    }
    return $base . array_reduce($existingMigrations, fn($carry, $fileName) => $carry . "\n - " . $fileName);
}
