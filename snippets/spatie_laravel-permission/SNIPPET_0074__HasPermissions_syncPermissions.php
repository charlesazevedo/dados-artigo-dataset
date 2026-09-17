<?php
/**
 * spatie_laravel-permission:SNIPPET_0074
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 442-451
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Remove all current permissions and set the given ones.
 *
 * @param  string|int|array|Permission|Collection|BackedEnum  $permissions
 * @return $this
 */
public function syncPermissions(...$permissions): static
{
    if ($this->getModel()->exists) {
        $this->collectPermissions($permissions);
        $this->permissions()->detach();
        $this->setRelation('permissions', collect());
    }
    return $this->givePermissionTo($permissions);
}
