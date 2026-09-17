<?php
/**
 * spatie_laravel-permission:SNIPPET_0052
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 424-444
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the model has exactly all of the given role(s).
 *
 * @param  string|array|Role|Collection|BackedEnum  $roles
 */
public function hasExactRoles($roles, ?string $guard = null): bool
{
    $this->loadMissing('roles');
    if (is_string($roles) && str_contains($roles, '|')) {
        $roles = $this->convertPipeToArray($roles);
    }
    if (is_string($roles)) {
        $roles = [$roles];
    }
    if ($roles instanceof Role) {
        $roles = [$roles->name];
    }
    $roles = collect()->make($roles)->map(fn($role) => $role instanceof Role ? $role->name : $role);
    return $this->roles->count() == $roles->count() && $this->hasAllRoles($roles, $guard);
}
