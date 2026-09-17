<?php
/**
 * spatie_laravel-permission:SNIPPET_0084
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasAssignedModels.php
 * Linhas ......: 101-119
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Group the given models by class, deduplicating IDs within each class.
 *
 * @param  Model|int|string|array<int, Model|int|string>|Collection<int, Model|int|string>  $models
 * @return array<class-string, list<int|string>>
 */
private function groupModelsByMorphClass(array|Collection|Model|int|string $models, ?string $modelClass): array
{
    $defaultModelClass = $this->resolveDefaultModelClass($modelClass);
    return collect(Arr::flatten(Arr::wrap($models)))->reject(fn($value) => $value === null || $value === '')->reduce(function (array $grouped, $value) use ($defaultModelClass) {
        $class = $value instanceof Model ? $value::class : $defaultModelClass;
        $id = $value instanceof Model ? $value->getKey() : $value;
        if (!in_array($id, $grouped[$class] ?? [], strict: true)) {
            $grouped[$class][] = $id;
        }
        return $grouped;
    }, []);
}
