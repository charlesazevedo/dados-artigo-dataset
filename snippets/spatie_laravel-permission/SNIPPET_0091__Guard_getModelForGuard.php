<?php
/**
 * spatie_laravel-permission:SNIPPET_0091
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Guard.php
 * Linhas ......: 84-94
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the model associated with a given guard name.
 */
public static function getModelForGuard(string $guard): ?string
{
    // Get the provider configuration for the given guard
    $provider = config("auth.guards.{$guard}.provider");
    if (!$provider) {
        return null;
    }
    return static::getProviderModel($provider);
}
