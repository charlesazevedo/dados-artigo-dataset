<?php
/**
 * spatie_laravel-permission:SNIPPET_0082
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasAssignedModels.php
 * Linhas ......: 47-56
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Remove this role from the given models.
 *
 * @param  Model|int|string|array<int, Model|int|string>|Collection<int, Model|int|string>  $models
 * @return $this
 */
public function removeFromModels(array|Collection|Model|int|string $models, ?string $modelClass = null): static
{
    foreach ($this->groupModelsByMorphClass($models, $modelClass) as $morphClass => $ids) {
        $this->relationForModel($morphClass)->detach($ids);
    }
    $this->unsetRelation('users');
    return $this;
}
