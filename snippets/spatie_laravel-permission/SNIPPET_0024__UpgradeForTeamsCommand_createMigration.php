<?php
/**
 * spatie_laravel-permission:SNIPPET_0024
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/UpgradeForTeamsCommand.php
 * Linhas ......: 60-72
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function createMigration(): bool
{
    try {
        $migrationStub = __DIR__ . "/../../database/migrations/{$this->migrationSuffix}.stub";
        copy($migrationStub, $this->getMigrationPath());
        return true;
    } catch (\Throwable $e) {
        $this->error($e->getMessage());
        return false;
    }
}
