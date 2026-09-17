<?php
/**
 * spatie_laravel-permission:SNIPPET_0089
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Guard.php
 * Linhas ......: 45-56
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the model class associated with a given provider.
 */
protected static function getProviderModel(string $provider): ?string
{
    // Get the provider configuration
    $providerConfig = config("auth.providers.{$provider}");
    // Handle LDAP provider or standard Eloquent provider
    if (isset($providerConfig['driver']) && $providerConfig['driver'] === 'ldap') {
        return $providerConfig['database']['model'] ?? null;
    }
    return $providerConfig['model'] ?? null;
}
