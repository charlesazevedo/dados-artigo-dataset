<?php
/**
 * spatie_laravel-permission:SNIPPET_0081
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasAssignedModels.php
 * Linhas ......: 21-39
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Assign this role to the given models without removing existing assignments.
 *
 * @param  Model|int|string|array<int, Model|int|string>|Collection<int, Model|int|string>  $models
 * @return $this
 */
public function assignToModels(array|Collection|Model|int|string $models, ?string $modelClass = null): static
{
    if (!$this->exists) {
        return $this;
    }
    $teamPivot = $this->teamPivot();
    foreach ($this->groupModelsByMorphClass($models, $modelClass) as $morphClass => $ids) {
        $relation = $this->relationForModel($morphClass);
        $existingIds = $relation->pluck(Config::morphKey())->all();
        $relation->attach(array_diff($ids, $existingIds), $teamPivot);
    }
    $this->unsetRelation('users');
    return $this;
}
