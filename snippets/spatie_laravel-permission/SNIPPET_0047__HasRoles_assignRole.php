<?php
/**
 * spatie_laravel-permission:SNIPPET_0047
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 218-263
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling, Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Assign the given role to the model.
 *
 * @param  string|int|array|Role|Collection|BackedEnum  ...$roles
 * @return $this
 */
public function assignRole(...$roles): static
{
    $roles = $this->collectRoles($roles);
    $model = $this->getModel();
    $teamPivot = app(PermissionRegistrar::class)->teams && !$this instanceof Permission ? [app(PermissionRegistrar::class)->teamsKey => getPermissionsTeamId()] : [];
    if ($model->exists) {
        if (app(PermissionRegistrar::class)->teams) {
            // explicit reload in case team has been changed since last load
            $this->load('roles');
        }
        $currentRoles = $this->roles->map(fn($role) => $role->getKey())->toArray();
        $this->roles()->attach(array_diff($roles, $currentRoles), $teamPivot);
        $model->unsetRelation('roles');
    } else {
        $class = $model::class;
        $saved = false;
        $class::saved(function ($object) use ($roles, $model, $teamPivot, &$saved) {
            if ($saved || $model->getKey() != $object->getKey()) {
                return;
            }
            $model->roles()->attach($roles, $teamPivot);
            $model->unsetRelation('roles');
            $saved = true;
        });
    }
    if ($this instanceof Permission) {
        $this->forgetCachedPermissions();
    }
    $this->forgetWildcardPermissionIndex();
    if (Config::eventsEnabled()) {
        event(new RoleAttachedEvent($this->getModel(), $roles));
    }
    return $this;
}
