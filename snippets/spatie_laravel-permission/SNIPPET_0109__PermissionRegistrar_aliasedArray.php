<?php
/**
 * spatie_laravel-permission:SNIPPET_0109
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 299-304
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Changes array keys with alias
 */
private function aliasedArray(array|Model $model): array
{
    return collect(is_array($model) ? $model : $model->getAttributes())->except($this->except)->keyBy(fn($value, $key) => $this->alias[$key] ?? $key)->all();
}
