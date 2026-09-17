<?php
/**
 * spatie_laravel-permission:SNIPPET_0092
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Guard.php
 * Linhas ......: 101-113
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Lookup a guard name relevant for the $class model and the current user.
 *
 * @param  string|Model  $class  model class object or name
 */
public static function getDefaultName(string|Model $class): string
{
    $default = config('auth.defaults.guard');
    $possible_guards = static::getNames($class);
    // return current-detected auth.defaults.guard if it matches one of those that have been checked
    if ($possible_guards->contains($default)) {
        return $default;
    }
    return $possible_guards->first() ?: $default;
}
