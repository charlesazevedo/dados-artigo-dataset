<?php
/**
 * spatie_laravel-permission:SNIPPET_0088
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Guard.php
 * Linhas ......: 19-40
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Return a collection of guard names suitable for the $model,
 * as indicated by the presence of a $guard_name property or a guardName() method on the model.
 *
 * @param  string|Model  $model  model class object or name
 */
public static function getNames(string|Model $model): Collection
{
    $class = is_object($model) ? $model::class : $model;
    if (is_object($model)) {
        if (method_exists($model, 'guardName')) {
            $guardName = $model->guardName();
        } else {
            $guardName = $model->getAttributeValue('guard_name');
        }
    }
    if (!isset($guardName)) {
        $guardName = (new ReflectionClass($class))->getDefaultProperties()['guard_name'] ?? null;
    }
    if ($guardName) {
        return collect($guardName);
    }
    return self::getConfigAuthGuards($class);
}
