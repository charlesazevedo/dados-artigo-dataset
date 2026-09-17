<?php
/**
 * spatie_laravel-permission:SNIPPET_0049
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 298-314
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling, Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Remove all current roles and set the given ones.
 *
 * @param  string|int|array|Role|Collection|BackedEnum  ...$roles
 * @return $this
 */
public function syncRoles(...$roles): static
{
    if ($this->getModel()->exists) {
        $this->collectRoles($roles);
        if (Config::eventsEnabled()) {
            $currentRoles = $this->roles()->get();
            if ($currentRoles->isNotEmpty()) {
                $this->removeRole($currentRoles);
            }
        } else {
            $this->roles()->detach();
            $this->setRelation('roles', collect());
        }
    }
    return $this->assignRole($roles);
}
