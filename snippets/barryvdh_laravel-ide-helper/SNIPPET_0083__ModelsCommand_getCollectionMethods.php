<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0083
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1549-1560
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Generates methods that return collections
 * @param Model $model
 */
protected function getCollectionMethods($model)
{
    $collectionClass = $this->getCollectionClass(get_class($model));
    if ($collectionClass !== '\\' . \Illuminate\Database\Eloquent\Collection::class) {
        $collectionClassInModel = $this->getClassNameInDestinationFile($model, $collectionClass);
        $collectionTypeHint = $this->getCollectionTypeHint($collectionClassInModel, 'static');
        $this->setMethod('get', $collectionTypeHint, ['$columns = [\'*\']']);
        $this->setMethod('all', $collectionTypeHint, ['$columns = [\'*\']']);
    }
}
