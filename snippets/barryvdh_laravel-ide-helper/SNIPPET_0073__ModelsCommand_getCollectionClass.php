<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0073
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1288-1299
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine a model classes' collection type.
 *
 * @see http://laravel.com/docs/eloquent-collections#custom-collections
 * @param string $className
 * @return string
 */
protected function getCollectionClass($className)
{
    // Return something in the very very unlikely scenario the model doesn't
    // have a newCollection() method.
    if (!method_exists($className, 'newCollection')) {
        return '\Illuminate\Database\Eloquent\Collection';
    }
    /** @var Model $model */
    $model = new $className();
    return '\\' . get_class($model->newCollection());
}
