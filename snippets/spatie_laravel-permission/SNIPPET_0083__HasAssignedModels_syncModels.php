<?php
/**
 * spatie_laravel-permission:SNIPPET_0083
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasAssignedModels.php
 * Linhas ......: 64-79
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Remove all current model associations and set the given ones.
 *
 * @param  Model|int|string|array<int, Model|int|string>|Collection<int, Model|int|string>  $models
 * @return $this
 */
public function syncModels(array|Collection|Model|int|string $models, ?string $modelClass = null): static
{
    if ($this->exists) {
        $this->newPivotQueryForRole()->delete();
    }
    $teamPivot = $this->teamPivot();
    foreach ($this->groupModelsByMorphClass($models, $modelClass) as $morphClass => $ids) {
        $this->relationForModel($morphClass)->attach($ids, $teamPivot);
    }
    $this->unsetRelation('users');
    return $this;
}
