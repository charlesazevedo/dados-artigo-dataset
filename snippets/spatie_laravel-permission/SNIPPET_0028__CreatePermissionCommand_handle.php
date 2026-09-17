<?php
/**
 * spatie_laravel-permission:SNIPPET_0028
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/CreatePermissionCommand.php
 * Linhas ......: 16-25
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function handle(): int
{
    $permissionClass = app(PermissionContract::class);
    $permission = $permissionClass::findOrCreate($this->argument('name'), $this->argument('guard'));
    $this->info("Permission `{$permission->name}` " . ($permission->wasRecentlyCreated ? 'created' : 'already exists'));
    return self::SUCCESS;
}
