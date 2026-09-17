<?php
/**
 * spatie_laravel-permission:SNIPPET_0090
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Guard.php
 * Linhas ......: 67-79
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get list of relevant guards for the $class model based on config(auth) settings.
 *
 * Lookup flow:
 * - get names of models for guards defined in auth.guards where a provider is set
 * - filter for provider models matching the model $class being checked
 * - keys() gives just the names of the matched guards
 * - return collection of guard names
 */
protected static function getConfigAuthGuards(string $class): Collection
{
    return collect(config('auth.guards'))->map(function ($guard) {
        if (!isset($guard['provider'])) {
            return null;
        }
        return static::getProviderModel($guard['provider']);
    })->filter(fn($model) => $class === $model)->keys();
}
