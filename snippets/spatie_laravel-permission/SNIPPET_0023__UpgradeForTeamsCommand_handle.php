<?php
/**
 * spatie_laravel-permission:SNIPPET_0023
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/UpgradeForTeamsCommand.php
 * Linhas ......: 16-58
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling, Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function handle(): int
{
    if (!Config::get('permission.teams')) {
        $this->error('Teams feature is disabled in your permission.php file.');
        $this->warn('Please enable the teams setting in your configuration.');
        return self::FAILURE;
    }
    $this->line('');
    $this->info('The teams feature setup is going to add a migration and a model');
    $existingMigrations = $this->alreadyExistingMigrations();
    if ($existingMigrations) {
        $this->line('');
        $this->warn($this->getExistingMigrationsWarning($existingMigrations));
    }
    $this->line('');
    if (!$this->confirm('Proceed with the migration creation?', true)) {
        return self::SUCCESS;
    }
    $this->line('');
    $this->line('Creating migration');
    if ($this->createMigration()) {
        $this->info('Migration created successfully.');
    } else {
        $this->error("Couldn't create migration.\n" . 'Check the write permissions within the database/migrations directory.');
    }
    $this->line('');
    return self::SUCCESS;
}
