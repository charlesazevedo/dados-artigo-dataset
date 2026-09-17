<?php
/**
 * spatie_laravel-permission:SNIPPET_0026
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/UpgradeForTeamsCommand.php
 * Linhas ......: 92-97
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getMigrationPath(?string $date = null): string
{
    $date = $date ?: now()->format('Y_m_d_His');
    return database_path("migrations/{$date}_{$this->migrationSuffix}");
}
