<?php
/**
 * spatie_laravel-permission:SNIPPET_0072
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 387-427
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Unnecessary Else, Static Coupling, Deep Nesting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Grant the given permission(s) to a role.
 *
 * @param  string|int|array|Permission|Collection|BackedEnum  $permissions
 * @return $this
 */
public function givePermissionTo(...$permissions): static
{
    $permissions = $this->collectPermissions($permissions);
    $model = $this->getModel();
    $teamPivot = app(PermissionRegistrar::class)->teams && !$this instanceof Role ? [app(PermissionRegistrar::class)->teamsKey => getPermissionsTeamId()] : [];
    if ($model->exists) {
        $currentPermissions = $this->permissions->map(fn($permission) => $permission->getKey())->toArray();
        $this->permissions()->attach(array_diff($permissions, $currentPermissions), $teamPivot);
        $model->unsetRelation('permissions');
    } else {
        $class = $model::class;
        $saved = false;
        $class::saved(function ($object) use ($permissions, $model, $teamPivot, &$saved) {
            if ($saved || $model->getKey() != $object->getKey()) {
                return;
            }
            $model->permissions()->attach($permissions, $teamPivot);
            $model->unsetRelation('permissions');
            $saved = true;
        });
    }
    if ($this instanceof Role) {
        $this->forgetCachedPermissions();
    }
    if (Config::eventsEnabled()) {
        event(new PermissionAttachedEvent($this->getModel(), $permissions));
    }
    $this->forgetWildcardPermissionIndex();
    return $this;
}
