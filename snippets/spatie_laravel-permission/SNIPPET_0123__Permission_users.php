<?php
/**
 * spatie_laravel-permission:SNIPPET_0123
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Permission.php
 * Linhas ......: 85-94
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * A permission belongs to some users of the model associated with its guard.
 */
public function users(): BelongsToMany
{
    return $this->morphedByMany(getModelForGuard($this->attributes['guard_name'] ?? config('auth.defaults.guard')), 'model', Config::modelHasPermissionsTable(), app(PermissionRegistrar::class)->pivotPermission, Config::morphKey());
}
