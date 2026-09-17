<?php
/**
 * spatie_laravel-permission:SNIPPET_0093
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Guard.php
 * Linhas ......: 118-143
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Lookup a passport guard
 */
public static function getPassportClient(?string $guard): ?Authorizable
{
    $guards = collect(config('auth.guards'))->where('driver', 'passport');
    if (!$guards->count()) {
        return null;
    }
    $authGuard = Auth::guard($guards->keys()[0]);
    if (!method_exists($authGuard, 'client')) {
        return null;
    }
    $client = $authGuard->client();
    if (!$guard || !$client) {
        return $client;
    }
    if (self::getNames($client)->contains($guard)) {
        return $client;
    }
    return null;
}
