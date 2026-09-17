<?php
/**
 * spatie_laravel-permission:SNIPPET_0085
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasAssignedModels.php
 * Linhas ......: 124-129
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Resolve the model class to use when raw IDs are passed.
 */
private function resolveDefaultModelClass(?string $modelClass): string
{
    return $modelClass ?? config('permission.models.default_model') ?? getModelForGuard($this->attributes['guard_name'] ?? config('auth.defaults.guard'));
}
