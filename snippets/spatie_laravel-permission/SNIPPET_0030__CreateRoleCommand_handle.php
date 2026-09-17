<?php
/**
 * spatie_laravel-permission:SNIPPET_0030
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Commands/CreateRoleCommand.php
 * Linhas ......: 21-47
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Poor Naming, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function handle(PermissionRegistrar $permissionRegistrar): int
{
    $roleClass = app(RoleContract::class);
    $teamIdAux = getPermissionsTeamId();
    setPermissionsTeamId($this->option('team-id') ?: null);
    if (!$permissionRegistrar->teams && $this->option('team-id')) {
        $this->warn('Teams feature disabled, argument --team-id has no effect. Either enable it in permissions config file or remove --team-id parameter');
        return self::SUCCESS;
    }
    $role = $roleClass::findOrCreate($this->argument('name'), $this->argument('guard'));
    setPermissionsTeamId($teamIdAux);
    $teams_key = $permissionRegistrar->teamsKey;
    if ($permissionRegistrar->teams && $this->option('team-id') && is_null($role->{$teams_key})) {
        $this->warn("Role `{$role->name}` already exists on the global team; argument --team-id has no effect");
    }
    $role->givePermissionTo($this->makePermissions($this->argument('permissions')));
    $this->info("Role `{$role->name}` " . ($role->wasRecentlyCreated ? 'created' : 'updated'));
    return self::SUCCESS;
}
